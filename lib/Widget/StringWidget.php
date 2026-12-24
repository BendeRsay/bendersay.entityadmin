<?php

namespace Bendersay\Entityadmin\Widget;

use Bendersay\Entityadmin\Helper\AdminEditHelper;
use Bendersay\Entityadmin\Helper\AdminListHelper;
use Bendersay\Entityadmin\Helper\AdminSectionListHelper;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

/**
 * Виджет строки с текстом.
 *
 * Доступные опции:
 * <ul>
 * <li> <b>EDIT_LINK</b> - отображать в виде ссылки на редактирование элемента </li>
 * <li> <b>STYLE</b> - inline-стили для input </li>
 * <li> <b>SIZE</b> - значение атрибута size для input </li>
 * <li> <b>TRANSLIT</b> - true, если поле будет транслитерироваться в символьный код</li>
 * <li> <b>MULTIPLE</b> - поддерживается множественный ввод. В таблице требуется наличие поля VALUE</li>
 * </ul>
 */
class StringWidget extends HelperWidget
{
    protected static $defaults = [
        'FILTER' => '%', //Фильтрация по подстроке, а не по точному соответствию.
        'EDIT_IN_LIST' => true,
    ];

    /**
     * Генерирует HTML для поля в списке
     *
     * @param \CAdminListRow $row
     * @param array $data - данные текущей строки
     *
     * @see AdminListHelper::addRowCell();
     *
     */
    public function generateRow(&$row, $data)
    {
        if ($this->getSettings('MULTIPLE')) {
        } else {
            if ($this->getSettings('EDIT_LINK') || $this->getSettings('SECTION_LINK')) {
                $pk = $this->helper->pk();

                if ($this->getSettings('SECTION_LINK')) {
                    $params = $this->helper->isPopup() ? $_GET : [];
                    $params['ID'] = $this->data[$pk];
                    $listHelper = $this->helper->getHelperClass(
                        $this->helper->isPopup() ? AdminSectionListHelper::className() : AdminListHelper::className()
                    );
                    $pageUrl = $listHelper::getUrl($params);
                    $value = '<span class="adm-submenu-item-link-icon adm-list-table-icon iblock-section-icon"></span>';
                } else {
                    $editHelper = $this->helper->getHelperClass(AdminEditHelper::className());
                    $pageUrl = $editHelper::getUrl([
                        'ID' => $this->data[$pk],
                    ]);
                }

                $value .= '<a href="' . $pageUrl . '">' . static::prepareToOutput($this->getValue()) . '</a>';
            } else {
                $value = static::prepareToOutput($this->getValue());
            }

            if ($this->getSettings('EDIT_IN_LIST') and !$this->getSettings('READONLY')) {
                $row->AddInputField($this->getCode(), ['style' => 'width:90%']);
            }

            $row->AddViewField($this->getCode(), $value);
        }
    }

    /**
     * @inheritdoc
     */
    public function showFilterHtml()
    {
        if ($this->getSettings('MULTIPLE')) {
            return;
        }

        if ($this->isFilterBetween()) {
            // Для диапазона используем базовую реализацию HelperWidget.
            parent::showFilterHtml();

            return;
        }

        // HTML генерируется шаблоном через механизм Bitrix\Main\Template\Template.
        print $this->renderTemplate(
            'string.filter',
            [
                'title' => $this->getSettings('TITLE'),
                'inputName' => $this->getFilterInputName(),
                'value' => $this->getCurrentFilterValue(),
            ]
        );
    }

    /**
     * @inheritdoc
     */
    protected function getEditHtml(): string
    {
        $linkHtml = '';

        if ($this->getSettings('TRANSLIT')) {
            //TODO: refactor this!
            $uniqId = get_class($this->entityName) . '_' . $this->getCode();
            $nameId = 'name_link_' . $uniqId;
            $linkedFunctionName = 'set_linked_' . get_class($this->entityName) . '_CODE';//FIXME: hardcode here!!!

            if (isset($this->entityName->{$this->entityName->pk()})) {
                $pkVal = $this->entityName->{$this->entityName->pk()};
            } else {
                $pkVal = '_new_';
            }

            $nameId .= $pkVal;
            $linkedFunctionName .= $pkVal;

            $linkHtml = '<img id="' . $nameId . '" title="' . htmlspecialcharsbx(Loc::getMessage(
                'IBSEC_E_LINK_TIP'
            )) . '" class="linked" src="/bitrix/themes/.default/icons/iblock/link.gif" onclick="' . $linkedFunctionName . '()" />';
        }

        // HTML генерируется шаблоном через механизм Bitrix\Main\Template\Template.
        return $this->renderTemplate(
            'string.edit',
            [
                'inputName' => $this->getEditInputName(),
                'value' => $this->getValue(),
                'size' => $this->getSettings('SIZE'),
                'style' => $this->getSettings('STYLE'),
                'linkHtml' => $linkHtml,
            ]
        );
    }

    /**
     * Рендерит PHP-шаблон виджета из папки lib/Widget/templates через механизм
     * шаблонов ядра Битрикс (Bitrix\Main\Template\Template).
     *
     * Механизм аналогичен render() компонентов: шаблон подключается в изолированной
     * области видимости, переменные передаются массивом, а результат возвращается
     * как строка. Путь шаблона относительный — ядро само подхватит переопределение
     * из /local/, если оно появится.
     *
     * @param string $templateName имя файла шаблона без расширения
     * @param array $parameters переменные, доступные внутри шаблона
     *
     * @return string сгенерированный HTML
     */
    protected function renderTemplate(string $templateName, array $parameters = []): string
    {
        $templatePath = \Bitrix\Main\Application::getDocumentRoot()
            . '/local/modules/bendersay.entityadmin/lib/Widget/templates/'
            . $templateName . '.php';

        $template = new \Bitrix\Main\Template\Template($templatePath, ['bendersay.entityadmin']);

        return $template->execute($parameters);
    }

    protected function getMultipleEditHtml()
    {
        $style = $this->getSettings('STYLE');
        $size = $this->getSettings('SIZE');
        $uniqueId = $this->getEditInputHtmlId();

        $rsEntityData = null;

        if (!empty($this->data['ID'])) {
            $entityName = $this->entityName;
            $rsEntityData = $entityName::getList([
                'select' => ['REFERENCE_' => $this->getCode() . '.*'],
                'filter' => ['=ID' => $this->data['ID']],
            ]);
        }

        ob_start();
        ?>

        <div id="<?= $uniqueId ?>-field-container" class="<?= $uniqueId ?>">
        </div>

        <script>
            var multiple = new MultipleWidgetHelper(
                '#<?= $uniqueId ?>-field-container',
                '{{field_original_id}}<input type="text" name="<?= $this->getCode(
                )?>[{{field_id}}][<?=$this->getMultipleField(
                    'VALUE'
                )?>]" style="<?=$style?>" size="<?=$size?>" value="{{value}}">'
            );
            <?php
            if ($rsEntityData) {
                while ($referenceData = $rsEntityData->fetch()) {
                    if (empty($referenceData['REFERENCE_' . $this->getMultipleField('ID')])) {
                        continue;
                    }

                    ?>
            multiple.addField({
                value: '<?= static::prepareToJs($referenceData['REFERENCE_' . $this->getMultipleField('VALUE')]) ?>',
                field_original_id: '<input type="hidden" name="<?= $this->getCode(
                )?>[{{field_id}}][<?= $this->getMultipleField('ID') ?>]"' +
                    ' value="<?= $referenceData['REFERENCE_' . $this->getMultipleField('ID')] ?>">',
                field_id: <?= $referenceData['REFERENCE_' . $this->getMultipleField('ID')] ?>
            });
            <?php
                }
            }
        ?>

            // TODO Добавление созданных полей
            multiple.addField();
        </script>
        <?php
        return ob_get_clean();
    }

    protected function getMultipleValueReadonly()
    {
        $rsEntityData = null;
        if (!empty($this->data['ID'])) {
            $entityName = $this->entityName;
            $rsEntityData = $entityName::getList([
                'select' => ['REFERENCE_' => $this->getCode() . '.*'],
                'filter' => ['=ID' => $this->data['ID']],
            ]);
        }

        $result = '';
        if ($rsEntityData) {
            while ($referenceData = $rsEntityData->fetch()) {
                if (empty($referenceData['REFERENCE_VALUE'])) {
                    continue;
                }

                $result .= '<div class="wrap_text" style="margin-bottom: 5px">'
                    . static::prepareToOutput($referenceData['REFERENCE_VALUE']) . '</div>';
            }
        }

        return $result;
    }
}
