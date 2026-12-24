<?php
/**
 * Шаблон виджета строки (фильтр списка).
 *
 * @var string $title      заголовок поля
 * @var string $inputName  имя input фильтра
 * @var string $value      текущее значение фильтра
 */
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
<tr>
    <td><?= htmlspecialcharsbx($title) ?></td>
    <td><input type="text" name="<?= htmlspecialcharsbx($inputName) ?>" size="47"
               value="<?= htmlspecialcharsbx($value) ?>"></td>
</tr>
