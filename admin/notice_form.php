<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();

$id       = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit   = $id > 0;
$_admin_page = 'notice';
$_page_title = $isEdit ? '공지사항 수정' : '공지사항 등록';

const ALLOWED_EXTS  = ['pdf', 'hwp', 'hwpx', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'png', 'zip'];
const MAX_FILE_BYTES = 10485760; // 10 MB
const MAX_FILE_COUNT = 5;

function nf_ext_label(string $name): string {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    return match($ext) {
        'pdf'          => 'PDF',
        'hwp', 'hwpx'  => 'HWP',
        'doc', 'docx'  => 'DOC',
        'xls', 'xlsx'  => 'XLS',
        'jpg', 'png'   => 'IMG',
        'zip'          => 'ZIP',
        default        => strtoupper($ext) ?: 'FILE',
    };
}
function nf_ext_color(string $name): string {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    return match($ext) {
        'pdf'          => 'ext-pdf',
        'hwp', 'hwpx'  => 'ext-hwp',
        'doc', 'docx'  => 'ext-doc',
        'xls', 'xlsx'  => 'ext-xls',
        'jpg', 'png'   => 'ext-img',
        'zip'          => 'ext-zip',
        default        => 'ext-etc',
    };
}
function nf_size(int $bytes): string {
    if ($bytes < 1024)    return $bytes . 'B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . 'KB';
    return round($bytes / 1048576, 1) . 'MB';
}

// ── POST: 개별 파일 삭제 ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_file') {
    csrf_verify();
    $fileId = (int)($_POST['file_id'] ?? 0);
    if ($fileId > 0) {
        try {
            delete_notice_file(get_db(), $fileId);
        } catch (Throwable $e) {
            flash('error', '파일 삭제 중 오류: ' . $e->getMessage());
        }
    }
    header('Location: ' . BASE_PATH . '/admin/notice_form.php?id=' . $id);
    exit;
}

// ── POST: 저장 ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $title    = trim($_POST['title']   ?? '');
    $content  = trim($_POST['content'] ?? '');
    $author   = trim($_POST['author']  ?? '관리자');
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;

    $errors   = [];
    if ($title === '')   $errors[] = '제목을 입력해주세요.';
    if ($content === '') $errors[] = '내용을 입력해주세요.';

    // ── 파일 검증 ───────────────────────────────────────────
    $newFiles = [];
    $hasNewFiles = !empty($_FILES['attachments']['name'][0]);

    if ($hasNewFiles) {
        $db = get_db();

        $existingCount = 0;
        if ($isEdit) {
            $cntStmt = $db->prepare('SELECT COUNT(*) FROM notice_files WHERE notice_id = ?');
            $cntStmt->execute([$id]);
            $existingCount = (int)$cntStmt->fetchColumn();
        }

        $rawCount = count(array_filter($_FILES['attachments']['name'], fn($n) => $n !== ''));

        if ($existingCount + $rawCount > MAX_FILE_COUNT) {
            $errors[] = sprintf(
                '첨부파일은 최대 %d개까지 가능합니다. (기존 %d개 + 신규 %d개)',
                MAX_FILE_COUNT, $existingCount, $rawCount
            );
        } else {
            for ($i = 0; $i < count($_FILES['attachments']['name']); $i++) {
                if ($_FILES['attachments']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;

                $fname = $_FILES['attachments']['name'][$i];
                $ferr  = $_FILES['attachments']['error'][$i];
                $fsize = (int)$_FILES['attachments']['size'][$i];
                $ftmp  = $_FILES['attachments']['tmp_name'][$i];

                if ($ferr !== UPLOAD_ERR_OK) {
                    $errors[] = "업로드 오류 [{$fname}]: 코드 {$ferr}";
                    continue;
                }
                $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
                if (!in_array($ext, ALLOWED_EXTS, true)) {
                    $errors[] = "허용되지 않는 파일 형식: {$fname}";
                    continue;
                }
                if ($fsize > MAX_FILE_BYTES) {
                    $errors[] = "파일 크기 초과 (최대 10MB): {$fname}";
                    continue;
                }
                // MIME 재확인 (fileinfo 확장 활성화 시에만 수행)
                if (function_exists('finfo_open')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime  = finfo_file($finfo, $ftmp);
                    finfo_close($finfo);
                    $safeMimes = [
                        'application/pdf', 'application/x-hwp', 'application/haansofthwp',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'image/jpeg', 'image/png',
                        'application/zip', 'application/x-zip-compressed',
                        'application/octet-stream',
                    ];
                    if (!in_array($mime, $safeMimes, true)) {
                        $errors[] = "허용되지 않는 파일 형식(MIME): {$fname}";
                        continue;
                    }
                }

                $newFiles[] = ['name' => $fname, 'tmp' => $ftmp, 'size' => $fsize, 'ext' => $ext];
            }
        }
    }

    // ── 검증 통과 시 저장 ────────────────────────────────────
    if (empty($errors)) {
        try {
            $db = get_db();
            if ($isEdit) {
                $db->prepare(
                    'UPDATE notice SET title=?, content=?, author=?, is_pinned=?, updated_at=NOW() WHERE id=?'
                )->execute([$title, $content, $author, $isPinned, $id]);
                flash('success', '공지사항이 수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO notice (title, content, author, is_pinned, view_count) VALUES (?, ?, ?, ?, 0)'
                )->execute([$title, $content, $author, $isPinned]);
                $id = (int)$db->lastInsertId();
                flash('success', '공지사항이 등록되었습니다.');
            }

            // 파일 저장 (notice DB 저장 성공 후 진행 — 파일 저장 실패는 부분 경고로 처리)
            $fileErrors = [];
            foreach ($newFiles as $f) {
                $storedName = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $f['ext'];
                $dest = NOTICE_UPLOAD_DIR . '/' . $storedName;
                if (move_uploaded_file($f['tmp'], $dest)) {
                    $db->prepare(
                        'INSERT INTO notice_files (notice_id, original_name, stored_name, file_path, file_size)
                         VALUES (?, ?, ?, ?, ?)'
                    )->execute([$id, $f['name'], $storedName, 'uploads/notice/' . $storedName, $f['size']]);
                } else {
                    $fileErrors[] = $f['name'];
                }
            }
            if (!empty($fileErrors)) {
                flash('error', '일부 파일 저장에 실패했습니다: ' . implode(', ', $fileErrors));
            }

            header('Location: ' . BASE_PATH . '/admin/notice_list.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'DB 오류: ' . $e->getMessage();
        }
    }

    $row = compact('title', 'content', 'author', 'isPinned');

} else {
    // ── GET: 초기값 ──────────────────────────────────────────
    $row    = ['title' => '', 'content' => '', 'author' => '관리자', 'isPinned' => 0];
    $errors = [];

    if ($isEdit) {
        try {
            $stmt = get_db()->prepare('SELECT * FROM notice WHERE id = ?');
            $stmt->execute([$id]);
            $fetched = $stmt->fetch();
            if (!$fetched) {
                flash('error', '존재하지 않는 공지사항입니다.');
                header('Location: ' . BASE_PATH . '/admin/notice_list.php');
                exit;
            }
            $row = [
                'title'    => $fetched['title'],
                'content'  => $fetched['content'],
                'author'   => $fetched['author'],
                'isPinned' => (int)$fetched['is_pinned'],
            ];
        } catch (Throwable $e) {
            flash('error', 'DB 오류: ' . $e->getMessage());
            header('Location: ' . BASE_PATH . '/admin/notice_list.php');
            exit;
        }
    }
}

// 기존 첨부파일 목록 (수정 화면)
$existingFiles = [];
if ($isEdit) {
    try {
        $stmt = get_db()->prepare(
            'SELECT id, original_name, file_size FROM notice_files WHERE notice_id = ? ORDER BY id ASC'
        );
        $stmt->execute([$id]);
        $existingFiles = $stmt->fetchAll();
    } catch (Throwable $e) {}
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>
  <div class="panel-body">

    <?php if (!empty($errors)): ?>
    <div class="flash flash-error" style="margin:0 0 16px">
      <?= implode('<br>', array_map('e', $errors)) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_PATH ?>/admin/notice_form.php"
          enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">

      <!-- 제목 -->
      <div class="form-row">
        <label for="f-title">제목<span class="req">*</span></label>
        <input type="text" id="f-title" name="title"
               value="<?= e($row['title']) ?>" maxlength="300" required>
      </div>

      <!-- 작성자 + 상단고정 -->
      <div class="form-grid" style="margin-bottom:4px">
        <div class="form-row">
          <label for="f-author">작성자</label>
          <input type="text" id="f-author" name="author"
                 value="<?= e($row['author']) ?>" maxlength="50">
        </div>
        <div class="form-row" style="display:flex;align-items:center;padding-top:26px">
          <div class="form-check">
            <input type="checkbox" id="f-pinned" name="is_pinned" value="1"
                   <?= $row['isPinned'] ? 'checked' : '' ?>>
            <label for="f-pinned">상단 고정</label>
          </div>
        </div>
      </div>

      <!-- 내용 -->
      <div class="form-row">
        <label for="f-content">내용<span class="req">*</span></label>
        <textarea id="f-content" name="content" rows="14" required><?= e($row['content']) ?></textarea>
        <div class="hint">줄바꿈이 그대로 표시됩니다.</div>
      </div>

      <!-- 기존 첨부파일 (수정 시) -->
      <?php if ($isEdit && !empty($existingFiles)): ?>
      <div class="form-row">
        <label>첨부파일 (기존 <?= count($existingFiles) ?>개)</label>
        <div class="nf-existing-list">
          <?php foreach ($existingFiles as $f): ?>
          <div class="nf-existing-item">
            <span class="nf-badge <?= nf_ext_color($f['original_name']) ?>"><?= nf_ext_label($f['original_name']) ?></span>
            <span class="nf-fname"><?= e($f['original_name']) ?></span>
            <span class="nf-fsize">(<?= nf_size((int)$f['file_size']) ?>)</span>
            <form method="POST" style="display:inline;margin:0"
                  onsubmit="return confirm('이 파일을 삭제하시겠습니까?')">
              <?= csrf_field() ?>
              <input type="hidden" name="action"  value="delete_file">
              <input type="hidden" name="file_id" value="<?= $f['id'] ?>">
              <input type="hidden" name="id"      value="<?= $id ?>">
              <button type="submit" class="btn btn-danger btn-xs">삭제</button>
            </form>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- 파일 추가 -->
      <?php
        $remaining = MAX_FILE_COUNT - count($existingFiles);
        $canUpload = $remaining > 0;
      ?>
      <div class="form-row">
        <label for="f-attachments">
          첨부파일 추가
          <span class="hint" style="font-weight:400;display:inline;margin-left:6px">
            (최대 <?= MAX_FILE_COUNT ?>개 / 파일당 10MB · 잔여 <?= max(0,$remaining) ?>개)
          </span>
        </label>
        <?php if ($canUpload): ?>
        <div class="nf-upload-area">
          <input type="file" id="f-attachments" name="attachments[]" multiple
                 accept=".pdf,.hwp,.hwpx,.doc,.docx,.xls,.xlsx,.jpg,.png,.zip"
                 data-max-files="<?= $remaining ?>"
                 onchange="nfPreview(this, <?= $remaining ?>)">
          <div class="nf-upload-hint">
            PDF · HWP · Word · Excel · JPG · PNG · ZIP, 파일당 최대 10MB
          </div>
        </div>
        <div id="nf-preview" class="nf-preview-list"></div>
        <?php else: ?>
        <p class="hint" style="padding:8px 0">첨부파일이 최대 <?= MAX_FILE_COUNT ?>개로 제한되어 있습니다. 기존 파일을 삭제 후 추가하세요.</p>
        <?php endif; ?>
      </div>

      <!-- 액션 버튼 -->
      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? '수정 저장' : '등록' ?></button>
        <a href="<?= BASE_PATH ?>/admin/notice_list.php" class="btn btn-secondary">취소</a>
        <?php if ($isEdit): ?>
          <a href="<?= BASE_PATH ?>/support/notice-view.php?id=<?= $id ?>" target="_blank"
             class="btn btn-link" style="margin-left:auto">프론트 미리보기 ↗</a>
        <?php endif; ?>
      </div>
    </form>

  </div>
</div>

<script>
var NF_ALLOWED = ['pdf','hwp','hwpx','doc','docx','xls','xlsx','jpg','png','zip'];
var NF_MAX_BYTES = <?= MAX_FILE_BYTES ?>;
var NF_EXT_LABEL = {
  pdf:'PDF', hwp:'HWP', hwpx:'HWP', doc:'DOC', docx:'DOC',
  xls:'XLS', xlsx:'XLS', jpg:'IMG', png:'IMG', zip:'ZIP'
};
var NF_EXT_COLOR = {
  pdf:'ext-pdf', hwp:'ext-hwp', hwpx:'ext-hwp', doc:'ext-doc', docx:'ext-doc',
  xls:'ext-xls', xlsx:'ext-xls', jpg:'ext-img', png:'ext-img', zip:'ext-zip'
};

function nfSize(b) {
  if (b < 1024)    return b + 'B';
  if (b < 1048576) return (b/1024).toFixed(1) + 'KB';
  return (b/1048576).toFixed(1) + 'MB';
}

function nfPreview(input, maxFiles) {
  var files  = Array.from(input.files);
  var prev   = document.getElementById('nf-preview');
  var errors = [];

  if (files.length > maxFiles) {
    errors.push('최대 ' + maxFiles + '개까지 추가할 수 있습니다.');
  } else {
    files.forEach(function(f) {
      var ext = f.name.split('.').pop().toLowerCase();
      if (NF_ALLOWED.indexOf(ext) === -1) errors.push('허용되지 않는 형식: ' + f.name);
      if (f.size > NF_MAX_BYTES)          errors.push('파일 크기 초과 (10MB): ' + f.name);
    });
  }

  if (errors.length) {
    prev.innerHTML = '<div class="flash flash-error" style="margin:6px 0 0">' + errors.join('<br>') + '</div>';
    input.value = '';
    return;
  }

  prev.innerHTML = files.map(function(f) {
    var ext   = f.name.split('.').pop().toLowerCase();
    var label = NF_EXT_LABEL[ext] || ext.toUpperCase();
    var color = NF_EXT_COLOR[ext] || 'ext-etc';
    return '<div class="nf-preview-item">'
      + '<span class="nf-badge ' + color + '">' + label + '</span>'
      + '<span class="nf-fname">' + f.name.replace(/&/g,'&amp;').replace(/</g,'&lt;') + '</span>'
      + '<span class="nf-fsize">(' + nfSize(f.size) + ')</span>'
      + '</div>';
  }).join('');
}
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
