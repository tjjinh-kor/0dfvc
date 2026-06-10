<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();

$id      = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit  = $id > 0;
$_admin_page = 'org_member';
$_page_title = $isEdit ? '담당자 수정' : '담당자 등록';

$uploadDir = dirname(__DIR__) . '/uploads/org/';
$depts = ['대표이사', '부사장', '감사', '이사', '과일부', '채소부', '관리부', '총무부', '경리부', '전산실'];

// ── POST: 저장 ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $dept          = trim($_POST['dept']          ?? '');
    $name          = trim($_POST['name']          ?? '');
    $position      = trim($_POST['position']      ?? '');
    $charge        = trim($_POST['charge']        ?? '');
    $phone         = trim($_POST['phone']         ?? '');
    $email         = trim($_POST['email']         ?? '');
    $sortOrder     = max(0, min(255, (int)($_POST['sort_order'] ?? 0)));
    $isActive      = isset($_POST['is_active']) ? 1 : 0;
    $existingPhoto = basename(trim($_POST['existing_photo'] ?? ''));

    $errors = [];
    if (!in_array($dept, $depts, true)) $errors[] = '부서를 선택해주세요.';
    if ($name === '')                   $errors[] = '성명을 입력해주세요.';

    // ── 사진 업로드 처리 ──────────────────────────────────
    $newPhoto = '';
    if (!empty($_FILES['photo']['name'])) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = '파일 업로드 오류가 발생했습니다. (코드: ' . $file['error'] . ')';
        } elseif ($file['size'] > 3 * 1024 * 1024) {
            $errors[] = '파일 크기는 3MB 이하여야 합니다.';
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
            $allowedExt  = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($mime, $allowedMime, true) || !in_array($ext, $allowedExt, true)) {
                $errors[] = '이미지 파일(jpg / png / webp)만 업로드 가능합니다.';
            } else {
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newPhoto = 'org_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newPhoto)) {
                    $errors[] = '파일 저장에 실패했습니다. 서버 권한을 확인해주세요.';
                    $newPhoto = '';
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            $db     = get_db();
            $photo  = $newPhoto !== '' ? $newPhoto : $existingPhoto;

            if ($isEdit) {
                // 새 사진 업로드 시 기존 파일 삭제
                if ($newPhoto !== '' && $existingPhoto !== '') {
                    $old = $uploadDir . $existingPhoto;
                    if (is_file($old)) @unlink($old);
                }
                $db->prepare(
                    'UPDATE organization_members
                     SET dept=?, name=?, position=?, charge=?, phone=?, email=?,
                         photo=?, sort_order=?, is_active=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([$dept, $name, $position, $charge, $phone, $email,
                            $photo, $sortOrder, $isActive, $id]);
                flash('success', '담당자 정보가 수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO organization_members
                     (dept, name, position, charge, phone, email, photo, sort_order, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$dept, $name, $position, $charge, $phone, $email,
                            $photo, $sortOrder, $isActive]);
                flash('success', '담당자가 등록되었습니다.');
            }
            header('Location: ' . BASE_PATH . '/admin/org_member_list.php');
            exit;

        } catch (Throwable $e) {
            if ($newPhoto !== '' && is_file($uploadDir . $newPhoto)) @unlink($uploadDir . $newPhoto);
            $errors[] = 'DB 오류: ' . $e->getMessage();
        }
    } else {
        if ($newPhoto !== '' && is_file($uploadDir . $newPhoto)) @unlink($uploadDir . $newPhoto);
    }

    // 오류 시 입력값 유지
    $row = compact('dept', 'name', 'position', 'charge', 'phone', 'email',
                   'sortOrder', 'isActive', 'existingPhoto');

} else {
    // ── GET ───────────────────────────────────────────────
    $errors = [];
    $row    = ['dept' => '', 'name' => '', 'position' => '', 'charge' => '',
               'phone' => '', 'email' => '', 'sortOrder' => 0, 'isActive' => 1, 'existingPhoto' => ''];

    if ($isEdit) {
        try {
            $stmt = get_db()->prepare('SELECT * FROM organization_members WHERE id = ?');
            $stmt->execute([$id]);
            $fetched = $stmt->fetch();
            if (!$fetched) {
                flash('error', '존재하지 않는 담당자입니다.');
                header('Location: ' . BASE_PATH . '/admin/org_member_list.php');
                exit;
            }
            $row = [
                'dept'          => $fetched['dept'],
                'name'          => $fetched['name'],
                'position'      => $fetched['position'],
                'charge'        => $fetched['charge'],
                'phone'         => $fetched['phone'],
                'email'         => $fetched['email'] ?? '',
                'sortOrder'     => (int)$fetched['sort_order'],
                'isActive'      => (int)$fetched['is_active'],
                'existingPhoto' => $fetched['photo'],
            ];
        } catch (Throwable $e) {
            flash('error', 'DB 오류: ' . $e->getMessage());
            header('Location: ' . BASE_PATH . '/admin/org_member_list.php');
            exit;
        }
    }
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/org_member_list.php" class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>
  <div class="panel-body">

    <?php if (!empty($errors)): ?>
    <div class="flash flash-error" style="margin:0 0 16px">
      <?= implode('<br>', array_map('e', $errors)) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_PATH ?>/admin/org_member_form.php"
          enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="hidden" name="existing_photo" value="<?= e($row['existingPhoto']) ?>">

      <div class="form-grid">
        <div class="form-row">
          <label for="f-dept">부서<span class="req">*</span></label>
          <select id="f-dept" name="dept" required>
            <option value="">-- 선택 --</option>
            <?php foreach ($depts as $d): ?>
              <option value="<?= e($d) ?>" <?= $row['dept'] === $d ? 'selected' : '' ?>>
                <?= e($d) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <label for="f-name">성명<span class="req">*</span></label>
          <input type="text" id="f-name" name="name"
                 value="<?= e($row['name']) ?>" maxlength="30" required>
        </div>
      </div>

      <div class="form-grid">
        <div class="form-row">
          <label for="f-position">직위</label>
          <input type="text" id="f-position" name="position"
                 value="<?= e($row['position']) ?>" maxlength="50"
                 placeholder="예: 이사, 부장, 과장">
        </div>
        <div class="form-row">
          <label for="f-charge">담당</label>
          <input type="text" id="f-charge" name="charge"
                 value="<?= e($row['charge']) ?>" maxlength="100"
                 placeholder="예: 사과 수입과일">
        </div>
      </div>

      <div class="form-grid">
        <div class="form-row">
          <label for="f-email">이메일</label>
          <input type="email" id="f-email" name="email"
                 value="<?= e($row['email']) ?>" maxlength="100"
                 placeholder="예: example@djcg.co.kr">
          <div class="hint">조직도 카드에 표시됩니다.</div>
        </div>
        <div class="form-row">
          <label for="f-sort">정렬 순서</label>
          <input type="number" id="f-sort" name="sort_order"
                 value="<?= (int)$row['sortOrder'] ?>" min="0" max="255"
                 style="width:90px">
          <div class="hint">숫자가 낮을수록 먼저 표시됩니다.</div>
        </div>
      </div>

      <div class="form-row">
        <label for="f-phone">연락처</label>
        <input type="text" id="f-phone" name="phone"
               value="<?= e($row['phone']) ?>" maxlength="20"
               placeholder="예: 010-0000-0000">
        <div class="hint">내부 관리용. 조직도 카드에는 표시되지 않습니다.</div>
      </div>

      <div class="form-row">
        <label for="f-photo">사진</label>
        <div>
          <?php if ($row['existingPhoto'] !== ''): ?>
            <div style="margin-bottom:10px;display:flex;align-items:center;gap:10px">
              <img src="<?= BASE_PATH ?>/uploads/org/<?= e(basename($row['existingPhoto'])) ?>"
                   alt="현재 사진"
                   style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:1px solid #ddd;">
              <span class="hint" style="display:inline;">현재 등록된 사진</span>
            </div>
          <?php endif; ?>
          <input type="file" id="f-photo" name="photo"
                 accept="image/jpeg,image/png,image/webp">
          <div class="hint">jpg / png / webp, 최대 3MB. 업로드 시 기존 사진이 교체됩니다.</div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-check">
          <input type="checkbox" id="f-active" name="is_active" value="1"
                 <?= $row['isActive'] ? 'checked' : '' ?>>
          <label for="f-active">활성화 (조직도에 표시)</label>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <?= $isEdit ? '수정 저장' : '등록' ?>
        </button>
        <a href="<?= BASE_PATH ?>/admin/org_member_list.php" class="btn btn-secondary">취소</a>
      </div>
    </form>

  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
