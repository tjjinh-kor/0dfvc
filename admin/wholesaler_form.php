<?php
require_once __DIR__ . '/_config.php';
admin_auth_required();

$id          = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$isEdit      = $id > 0;
$_admin_page = 'wholesaler';
$_page_title = $isEdit ? '중도매인 수정' : '중도매인 등록';

// ── POST: 저장 ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $brokcode    = trim($_POST['brokcode']        ?? '');
    $category    = trim($_POST['category']        ?? '');
    $companyName = trim($_POST['company_name']    ?? '');
    $rep         = trim($_POST['representative']  ?? '');
    $items       = trim($_POST['items']           ?? '');
    $phone       = trim($_POST['phone']           ?? '');
    $websiteUrl  = trim($_POST['website_url']     ?? '');
    $note        = trim($_POST['note']            ?? '');
    $isActive    = isset($_POST['is_active']) ? 1 : 0;
    $sortOrder   = (int)($_POST['sort_order']     ?? 0);

    $errors = [];
    if ($brokcode === '')                              $errors[] = '중도매인번호를 입력해주세요.';
    elseif (strlen($brokcode) > 5)                    $errors[] = '중도매인번호는 5자 이내로 입력해주세요.';
    if (!in_array($category, ['과일', '채소'], true)) $errors[] = '부류를 선택해주세요.';
    if ($companyName === '')                           $errors[] = '상호명을 입력해주세요.';

    if (empty($errors)) {
        try {
            $db = get_db();
            if ($isEdit) {
                $ck = $db->prepare('SELECT COUNT(*) FROM wholesalers WHERE brokcode = ? AND id != ?');
                $ck->execute([$brokcode, $id]);
            } else {
                $ck = $db->prepare('SELECT COUNT(*) FROM wholesalers WHERE brokcode = ?');
                $ck->execute([$brokcode]);
            }
            if ((int)$ck->fetchColumn() > 0) {
                $errors[] = "중도매인번호 '{$brokcode}'는 이미 사용 중입니다.";
            }
        } catch (Throwable $e) {}
    }

    if (empty($errors)) {
        try {
            $db = get_db();
            if ($isEdit) {
                $db->prepare(
                    'UPDATE wholesalers
                     SET brokcode=?, category=?, company_name=?, representative=?,
                         items=?, phone=?, website_url=?, note=?,
                         is_active=?, sort_order=?, updated_at=NOW()
                     WHERE id=?'
                )->execute([
                    $brokcode, $category, $companyName,
                    $rep  ?: null, $items ?: null, $phone ?: null,
                    $websiteUrl ?: null, $note ?: null,
                    $isActive, $sortOrder, $id,
                ]);
                flash('success', '중도매인 정보가 수정되었습니다.');
            } else {
                $db->prepare(
                    'INSERT INTO wholesalers
                     (brokcode, category, company_name, representative,
                      items, phone, website_url, note, is_active, sort_order)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([
                    $brokcode, $category, $companyName,
                    $rep  ?: null, $items ?: null, $phone ?: null,
                    $websiteUrl ?: null, $note ?: null,
                    $isActive, $sortOrder,
                ]);
                flash('success', '중도매인이 등록되었습니다.');
            }
            header('Location: ' . BASE_PATH . '/admin/wholesaler_list.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'DB 오류: ' . $e->getMessage();
        }
    }

    $row = compact('brokcode', 'category', 'companyName', 'rep', 'items', 'phone', 'websiteUrl', 'note', 'isActive', 'sortOrder');

} else {
    // ── GET: 초기값 ──────────────────────────────────────────
    $row    = [
        'brokcode' => '', 'category' => '과일', 'companyName' => '',
        'rep' => '', 'items' => '', 'phone' => '',
        'websiteUrl' => '', 'note' => '', 'isActive' => 1, 'sortOrder' => 0,
    ];
    $errors = [];

    if ($isEdit) {
        try {
            $stmt = get_db()->prepare('SELECT * FROM wholesalers WHERE id = ?');
            $stmt->execute([$id]);
            $fetched = $stmt->fetch();
            if (!$fetched) {
                flash('error', '존재하지 않는 중도매인입니다.');
                header('Location: ' . BASE_PATH . '/admin/wholesaler_list.php');
                exit;
            }
            $row = [
                'brokcode'    => $fetched['brokcode'],
                'category'    => $fetched['category'],
                'companyName' => $fetched['company_name'],
                'rep'         => $fetched['representative'] ?? '',
                'items'       => $fetched['items']          ?? '',
                'phone'       => $fetched['phone']          ?? '',
                'websiteUrl'  => $fetched['website_url']    ?? '',
                'note'        => $fetched['note']           ?? '',
                'isActive'    => (int)$fetched['is_active'],
                'sortOrder'   => (int)$fetched['sort_order'],
            ];
        } catch (Throwable $e) {
            flash('error', 'DB 오류: ' . $e->getMessage());
            header('Location: ' . BASE_PATH . '/admin/wholesaler_list.php');
            exit;
        }
    }
}

require_once __DIR__ . '/admin_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <span class="panel-title"><?= e($_page_title) ?></span>
    <a href="<?= BASE_PATH ?>/admin/wholesaler_list.php" class="btn btn-secondary btn-sm">← 목록으로</a>
  </div>
  <div class="panel-body">

    <?php if (!empty($errors)): ?>
    <div class="flash flash-error" style="margin:0 0 16px">
      <?= implode('<br>', array_map('e', $errors)) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_PATH ?>/admin/wholesaler_form.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">

      <!-- 중도매인번호 + 부류 -->
      <div class="form-grid">
        <div class="form-row">
          <label for="f-brokcode">중도매인번호<span class="req">*</span></label>
          <input type="text" id="f-brokcode" name="brokcode"
                 value="<?= e($row['brokcode']) ?>" maxlength="5" required
                 placeholder="예: 101">
          <div class="hint">최대 5자리</div>
        </div>
        <div class="form-row">
          <label for="f-category">부류<span class="req">*</span></label>
          <select id="f-category" name="category" required>
            <option value="">선택하세요</option>
            <option value="과일" <?= $row['category'] === '과일' ? 'selected' : '' ?>>과일</option>
            <option value="채소" <?= $row['category'] === '채소' ? 'selected' : '' ?>>채소</option>
          </select>
        </div>
      </div>

      <!-- 상호명 -->
      <div class="form-row">
        <label for="f-company">상호명<span class="req">*</span></label>
        <input type="text" id="f-company" name="company_name"
               value="<?= e($row['companyName']) ?>" maxlength="100" required>
      </div>

      <!-- 대표자 + 연락처 -->
      <div class="form-grid">
        <div class="form-row">
          <label for="f-rep">대표자</label>
          <input type="text" id="f-rep" name="representative"
                 value="<?= e($row['rep']) ?>" maxlength="50">
        </div>
        <div class="form-row">
          <label for="f-phone">연락처</label>
          <input type="text" id="f-phone" name="phone"
                 value="<?= e($row['phone']) ?>" maxlength="30"
                 placeholder="예: 042-123-4567">
        </div>
      </div>

      <!-- 취급품목 -->
      <div class="form-row">
        <label for="f-items">취급품목</label>
        <input type="text" id="f-items" name="items"
               value="<?= e($row['items']) ?>" maxlength="255">
      </div>

      <!-- 홍보사이트 -->
      <div class="form-row">
        <label for="f-website">홍보사이트 URL</label>
        <input type="url" id="f-website" name="website_url"
               value="<?= e($row['websiteUrl']) ?>" maxlength="255"
               placeholder="https://">
        <div class="hint">입력 시 비고 대신 홍보사이트 링크가 표시됩니다.</div>
      </div>

      <!-- 비고 -->
      <div class="form-row">
        <label for="f-note">비고</label>
        <input type="text" id="f-note" name="note"
               value="<?= e($row['note']) ?>" maxlength="255">
      </div>

      <!-- 노출여부 + 정렬순서 -->
      <div class="form-grid">
        <div class="form-row" style="display:flex;align-items:center;padding-top:26px">
          <div class="form-check">
            <input type="checkbox" id="f-active" name="is_active" value="1"
                   <?= $row['isActive'] ? 'checked' : '' ?>>
            <label for="f-active">노출</label>
          </div>
        </div>
        <div class="form-row">
          <label for="f-sort">정렬순서</label>
          <input type="number" id="f-sort" name="sort_order"
                 value="<?= (int)$row['sortOrder'] ?>" min="0" max="9999"
                 style="width:100px">
          <div class="hint">숫자가 작을수록 앞에 표시됩니다.</div>
        </div>
      </div>

      <!-- 액션 버튼 -->
      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? '수정 저장' : '등록' ?></button>
        <a href="<?= BASE_PATH ?>/admin/wholesaler_list.php" class="btn btn-secondary">취소</a>
        <?php if ($isEdit): ?>
          <a href="<?= BASE_PATH ?>/market/wholesaler.php" target="_blank"
             class="btn btn-link" style="margin-left:auto">프론트 미리보기 ↗</a>
        <?php endif; ?>
      </div>
    </form>

  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
