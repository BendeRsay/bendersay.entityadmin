<?php
/**
 * Шаблон виджета строки (режим редактирования).
 *
 * Доступные переменные (передаются из StringWidget::renderEdit()):
 * @var string $inputName  имя input
 * @var string $value      текущее значение
 * @var string $size       атрибут size
 * @var string $style      inline-стили
 * @var string $linkHtml   HTML ссылки-картинки для транслитерации (или пусто)
 */
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
<input type="text"
       name="<?= htmlspecialcharsbx($inputName) ?>"
       value="<?= htmlspecialcharsbx($value) ?>"
<?php if ($size): ?> size="<?= htmlspecialcharsbx($size) ?>"<?php endif; ?>
<?php if ($style): ?> style="<?= htmlspecialcharsbx($style) ?>"<?php endif; ?>
/><?= $linkHtml ?>
