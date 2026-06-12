<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();

$id          = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit      = $id > 0;
$_admin_page = 'social_gallery';
$_page_title = $isEdit ? '활동사진 수정' : '활동사진 등록';

const SG_ALLOWED_EXTS  = ['jpg', 'jpeg', 'png', 'webp'];
const SG_MAX_FILE_BYTES = 5242880; // 5 MB

// ── POST: 이미지 삭제 (수정 화면에서 현재 이미지만 제거) ─────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'remove_image') {
    csrf_verify();
    if ($isEdit) {
        try {
            $db = get_db();
            $row = $db->prepare('SELECT image_name FROM social_gallery WHERE id = ?');
            $row->execute([$id]);
            $cur = $row->fetch();
            if ($cur && $cur['image_name']) {
                $path = SOCIAL_UPLOAD_DIR . '/' . $cur['image_name'];
                if (file_exists($path)) @unlink($path);
                $db->prepare('UPDATE social_gallery SET image_name = NULL WHERE id = ?')->execute([$id]);
            }
            flash('success', '이미지가 삭제되었습니다.');
        } catch (Throwable $e) {
            flash('error', '오류: ' . $e->getMessage());
        }
    }
    header('Location: ' . BASE_PATH . '/admin/social_gallery_form.php?id=' . $id);
    exit;
}

// ── POST: 저장 ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $category  = in_array($_POST['category'] ?? '', ['sharing']) ? 'sharing' : 'volunteer';
    $eventType = trim($_POST['event_type'] ?? '');
    $title     = trim($_POST['title']      ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $caption   = trim($_POST['caption']    ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);

    if ($category !== 'sharing') $eventType = null;
    if ($eventType === '')       $eventType = null;

    $errors = [];
    if ($title === '')     $errors[] = '제목을 입력해주세요.';
    if ($eventDate === '') $errors[] = '활동일을 입력해주세요.';
    if ($eventDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate)) {
        $errors[] = '활동일 형식이 올바르지 않습니다. (YYYY-MM-DD)';
    }

    // ── 이미지 처리 ─────────────────────────────────────────
    $newImageName = null;
    $hasNewImage  = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($hasNewImage) {
        $fErr  = $_FILES['image']['error'];
        $fSize = (int)$_FILES['image']['size'];
        $fName = $_FILES['image']['name'];
        $fTmp  = $_FILES['image']['tmp_name'];

        if ($fErr !== UPLOAD_ERR_OK) {
            $uploadErrMsgs = [
                UPLOAD_ERR_INI_SIZE   => '파일 크기가 서버 설정(upload_max_filesize=' . ini_get('upload_max_filesize') . ')을 초과했습니다. 서버를 재시작하거나 .user.ini 설정을 확인해주세요.',
                UPLOAD_ERR_FORM_SIZE  => '파일 크기가 폼 MAX_FILE_SIZE 제한을 초과했습니다.',
                UPLOAD_ERR_PARTIAL    => '파일이 일부만 업로드되었습니다. 다시 시도해주세요.',
                UPLOAD_ERR_NO_FILE    => '업로드된 파일이 없습니다.',
                UPLOAD_ERR_NO_TMP_DIR => '임시 폴더를 찾을 수 없습니다. (upload_tmp_dir 미설정)',
                UPLOAD_ERR_CANT_WRITE => '파일을 디스크에 저장할 수 없습니다. (쓰기 권한 부족)',
                UPLOAD_ERR_EXTENSION  => 'PHP 확장에 의해 업로드가 차단되었습니다.',
            ];
            error_log('[SOCIAL_GALLERY] upload error=' . $fErr . ' name=' . $fName . ' size=' . $fSize . ' upload_max_filesize=' . ini_get('upload_max_filesize') . ' post_max_size=' . ini_get('post_max_size'));
            $errors[] = $uploadErrMsgs[$fErr] ?? '업로드 오류 (코드 ' . $fErr . ')';
        } else {
            $ext = strtolower(pathinfo($fName, PATHINFO_EXTENSION));
            if (!in_array($ext, SG_ALLOWED_EXTS, true)) {
                $errors[] = '허용되지 않는 파일 형식입니다. (jpg, jpeg, png, webp만 가능)';
            } elseif ($fSize > SG_MAX_FILE_BYTES) {
                $errors[] = '파일 크기는 최대 5MB까지 가능합니다.';
            } else {
                if (function_exists('finfo_open')) {
                    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
                    $mime     = finfo_file($finfo, $fTmp);
                    finfo_close($finfo);
                    $safeMimes = ['image/jpeg', 'image/png', 'image/webp'];
                    if (!in_array($mime, $safeMimes, true)) {
                        $errors[] = '허용되지 않는 이미지 형식입니다.';
                    }
                }
                if (empty($errors)) {
                    if (!is_dir(SOCIAL_UPLOAD_DIR)) {
                        mkdir(SOCIAL_UPLOAD_DIR, 0755, true);
                    }
                    $storedName = bin2hex(random_bytes(12)) . '.' . $ext;
                    if (!move_uploaded_file($fTmp, SOCIAL_UPLOAD_DIR . '/' . $storedName)) {
                        $errors[] = '파일 저장에 실패했습니다.';
                    } else {
                        $newImageName = $storedName;
                    }
                }
            }
        }
    }

    // ── DB 저장 ─────────────────────────────────────────────
    if (empty($errors)) {
        try {
            $db = get_db();

            if ($isEdit) {
                $setCols = 'category=?, event_type=?, title=?, event_date=?, caption=?, sort_order=?, updated_at=NOW()';
                $params  = [$category, $eventType, $title, $eventDate, $caption, $sortOrder];

                if ($newImageName !== null) {
                    // 기존 이미지 삭제
                    $oldStmt = $db->prepare('SELECT image_name FROM social_gallery WHERE id = ?');
                    $oldStmt->execute([$id]);
                    $oldRow  = $oldStmt->fetch();
                    if ($oldRow && $oldRow['image_name']) {
                        $oldPath = SOCIAL_UPLOAD_DIR . '/' . $oldRow['image_name'];
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                    $setCols .= ', image_name=?';
                    $params[]  = $newImageName;
                }

                $params[] = $id;
                $db->prepare("UPDATE social_gallery SET {$setCols} WHERE id=?")->execute($params);
                flash('success', '활동사진이 수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO social_gallery
                     (category, event_type, title, event_date, caption, image_name, sort_order)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                )->execute([$category, $eventType, $title, $eventDate, $caption, $newImageName, $sortOrder]);
                flash('success', '활동사진이 등록되었습니다.');
            }

            header('Location: ' . BASE_PATH . '/admin/social_gallery_list.php?cat=' . urlencode($category));
            exit;
        } catch (Throwable $e) {
            if ($newImageName) @unlink(SOCIAL_UPLOAD_DIR . '/' . $newImageName);
            $errors[] = 'DB 오류: ' . $e->getMessage();
        }
    }

    $row = compact('category', 'eventType', 'title', 'eventDate', 'caption', 'sortOrder');
    if ($isEdit) {
        $imgStmt = $db->prepare('SELECT image_name FROM social_gallery WHERE id=?');
        $imgStmt->execute([$id]);
        $imgRow = $imgStmt->fetch();
        $row['image_name'] = $imgRow ? $imgRow['image_name'] : null;
    } else {
        $row['image_name'] = null;
    }
} else {
    // GET: 기존 데이터 로드 (수정) 또는 기본값 (등록)
    if ($isEdit) {
        try {
            $stmt = get_db()->prepare('SELECT * FROM social_gallery WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if (!$row) {
                flash('error', '항목을 찾을 수 없습니다.');
                header('Location: ' . BASE_PATH . '/admin/social_gallery_list.php');
                exit;
            }
        } catch (Throwable $e) {
            flash('error', 'DB 오류: ' . $e->getMessage());
            header('Location: ' . BASE_PATH . '/admin/social_gallery_list.php');
            exit;
        }
    } else {
        $defaultCat = in_array($_GET['cat'] ?? '', ['sharing']) ? 'sharing' : 'volunteer';
        $row = [
            'category'   => $defaultCat,
            'event_type' => null,
            'title'      => '',
            'event_date' => date('Y-m-d'),
            'caption'    => '',
            'image_name' => null,
            'sort_order' => 0,
        ];
    }
    $errors = [];
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel" style="max-width:700px">
  <div class="panel-head">
    <span><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/social_gallery_list.php?cat=<?= e($row['category'] ?? 'volunteer') ?>"
       class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>

  <?php if (!empty($errors)): ?>
  <div class="flash flash-error" style="margin:12px 16px 0">
    <?php foreach ($errors as $err): ?>
    <div><?= e($err) ?></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($isEdit && !empty($row['image_name'])): ?>
  <div class="form-row" style="padding:12px 16px;border-bottom:1px solid #e5e9ef">
    <label class="form-label">현재 이미지</label>
    <div>
      <img src="/uploads/social/<?= e($row['image_name']) ?>" alt="현재 이미지"
           style="max-width:280px;max-height:180px;object-fit:cover;border-radius:6px;border:1px solid #e5e9ef;display:block;margin-bottom:8px">
      <form method="POST" style="display:inline"
            onsubmit="return confirm('현재 이미지를 삭제하시겠습니까?')">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="remove_image">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit" class="btn btn-danger btn-xs">현재 이미지 삭제</button>
      </form>
      <span class="text-muted" style="font-size:12px;margin-left:8px">새 이미지 업로드 시 자동 교체됩니다.</span>
    </div>
  </div>
  <?php endif; ?>

  <div class="panel-body">
    <form method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <?php if ($isEdit): ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <?php endif; ?>

      <!-- 카테고리 -->
      <div class="form-row">
        <label class="form-label">카테고리 <span class="required">*</span></label>
        <select name="category" id="sg-category" class="form-control" style="width:200px" required>
          <option value="volunteer" <?= ($row['category'] ?? '') === 'volunteer' ? 'selected' : '' ?>>복지관후원</option>
          <option value="sharing"   <?= ($row['category'] ?? '') === 'sharing'   ? 'selected' : '' ?>>나눔행사</option>
        </select>
      </div>

      <!-- 행사구분 (sharing일 때만) -->
      <div class="form-row" id="sg-event-type-row" style="<?= ($row['category'] ?? '') !== 'sharing' ? 'display:none' : '' ?>">
        <label class="form-label">행사구분</label>
        <select name="event_type" class="form-control" style="width:200px">
          <option value="">선택 안 함</option>
          <option value="kimchi"  <?= ($row['event_type'] ?? '') === 'kimchi'  ? 'selected' : '' ?>>김장나눔</option>
          <option value="jjajang" <?= ($row['event_type'] ?? '') === 'jjajang' ? 'selected' : '' ?>>짜장면나눔</option>
        </select>
      </div>

      <!-- 제목 -->
      <div class="form-row">
        <label class="form-label">제목 <span class="required">*</span></label>
        <input type="text" name="title" value="<?= e($row['title'] ?? '') ?>"
               class="form-control" maxlength="200" required
               placeholder="예: 2025년 정기 농산물 나눔 — 3월">
      </div>

      <!-- 활동일 -->
      <div class="form-row">
        <label class="form-label">활동일 <span class="required">*</span></label>
        <input type="date" name="event_date" value="<?= e($row['event_date'] ?? date('Y-m-d')) ?>"
               class="form-control" style="width:180px" required>
      </div>

      <!-- 설명 -->
      <div class="form-row">
        <label class="form-label">설명</label>
        <textarea name="caption" class="form-control" rows="3"
                  placeholder="라이트박스에 표시될 설명 (선택)"><?= e($row['caption'] ?? '') ?></textarea>
      </div>

      <!-- 이미지 업로드 -->
      <div class="form-row">
        <label class="form-label">새 이미지 업로드</label>
        <div>
          <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control" style="width:auto">
          <div class="text-muted" style="font-size:12px;margin-top:5px">jpg, jpeg, png, webp / 최대 5MB<?= ($isEdit && !empty($row['image_name'])) ? ' · 업로드 시 기존 이미지 자동 교체' : '' ?></div>
        </div>
      </div>

      <!-- 정렬순서 -->
      <div class="form-row">
        <label class="form-label">정렬순서</label>
        <input type="number" name="sort_order" value="<?= (int)($row['sort_order'] ?? 0) ?>"
               class="form-control" style="width:100px" min="0">
        <span class="text-muted" style="font-size:12px;margin-left:8px">숫자가 낮을수록 먼저 표시 (같은 날짜 내)</span>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? '수정 저장' : '등록' ?></button>
        <a href="<?= BASE_PATH ?>/admin/social_gallery_list.php?cat=<?= e($row['category'] ?? 'volunteer') ?>"
           class="btn btn-secondary">취소</a>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('sg-category').addEventListener('change', function () {
  document.getElementById('sg-event-type-row').style.display =
    this.value === 'sharing' ? '' : 'none';
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
