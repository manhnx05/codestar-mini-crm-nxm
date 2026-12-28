<?php
declare(strict_types=1);
$editing = isset($row['id']);
$action = $editing ? $basePath . '/update?id=' . (int) $row['id'] : $basePath;
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0"><?= $editing ? 'Cập nhật' : 'Thêm' ?> <?= \App\Support\e($title) ?></h1>
            <a class="btn btn-outline-light" href="<?= \App\Support\e($basePath) ?>">Quay lại</a>
        </div>
        <div class="card border-secondary"><div class="card-body p-4">
            <form method="post" action="<?= \App\Support\e($action) ?>">
                <?= \App\Support\csrf_field() ?>
                <?php foreach ($fields as $field => $definition):
                    $type = $definition['type'] ?? ($field === 'description' || $field === 'notes' ? 'textarea' : 'text');
                    $value = $row[$field] ?? '';
                ?>
                    <div class="mb-3">
                        <label class="form-label" for="<?= \App\Support\e($field) ?>"><?= \App\Support\e($definition['label']) ?></label>
                        <?php if ($type === 'select'): ?>
                            <select class="form-select" id="<?= \App\Support\e($field) ?>" name="<?= \App\Support\e($field) ?>" required>
                                <option value="">-- Chọn --</option>
                                <?php if (isset($definition['values'])): ?>
                                    <?php foreach ($definition['values'] as $optionValue => $optionLabel): ?>
                                        <option value="<?= \App\Support\e($optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= \App\Support\e($optionLabel) ?></option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <?php foreach (($options[$definition['options']] ?? []) as $option): ?>
                                        <option value="<?= (int) $option['id'] ?>" <?= (string) $value === (string) $option['id'] ? 'selected' : '' ?>>
                                            <?= \App\Support\e(($option['course_name'] ?? '') !== '' ? $option['course_name'] . ' — ' : '') ?><?= \App\Support\e($option['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        <?php elseif ($type === 'textarea'): ?>
                            <textarea class="form-control" id="<?= \App\Support\e($field) ?>" name="<?= \App\Support\e($field) ?>" rows="3"><?= \App\Support\e($value) ?></textarea>
                        <?php else: ?>
                            <?php
                            $inputType = match ($field) {
                                'tuition', 'capacity' => 'number',
                                'start_date', 'end_date' => 'date',
                                'email' => 'email',
                                'password' => 'password',
                                default => 'text',
                            };
                            $step = $field === 'tuition' ? '0.01' : '1';
                            ?>
                            <input class="form-control" id="<?= \App\Support\e($field) ?>" name="<?= \App\Support\e($field) ?>" type="<?= $inputType ?>" value="<?= $inputType === 'password' ? '' : \App\Support\e($value) ?>" <?= $inputType === 'number' ? 'min="0" step="' . $step . '"' : '' ?> <?= $field === 'password' && $editing ? '' : 'required' ?>>
                            <?php if ($field === 'password' && $editing): ?><div class="form-text">Để trống nếu không muốn đổi mật khẩu.</div><?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Lưu thay đổi' : 'Tạo mới' ?></button>
            </form>
        </div></div>
    </div>
</div>
