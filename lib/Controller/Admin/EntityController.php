<?php

/**
 * Пример AJAX-контроллера на базе Bitrix\Main\Engine\Controller.
 *
 * Вызывается ядром БЕЗ какой-либо регистрации маршрута по URL:
 *   POST /bitrix/admin/bendersay_entityadmin_ajax.php/Entity/list
 * (для публичной части — /bitrix/services/main/ajax.php?mode=admin&c=bendersay.entityadmin\EntityController&action=list)
 *
 * Engine\Controller автоматически:
 *  - проверяет CSRF-токен для POST-запросов;
 *  - сериализует возвращаемый массив в JSON ({status, result});
 *  - преобразует public-методы в экшены (actionList() => action "list").
 */

namespace Bendersay\Entityadmin\Controller\Admin;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class EntityController extends Controller
{
    public function configureActions(): void
    {
        // Здесь можно точечно назначать prefetch/csrf-политики экшенов.
    }

    /**
     * Экшен "list": список зарегистрированных сущностей модуля.
     * @return array
     */
    public function listAction(): array
    {
        $this->checkModule();

        $result = [];
        // Интеграция с существующим реестром сущностей модуля (ORM-таблица namespaces):
        $iterator = \Bendersay\Entityadmin\Entity\EntityNameSpaceTable::getList([
            'select' => ['ID', 'NAMESPACE'],
            'order' => ['ID' => 'ASC'],
        ]);
        foreach ($iterator as $entity) {
            $result[] = [
                'id' => $entity['NAMESPACE'],
                'name' => $entity['NAMESPACE'],
            ];
        }

        return $result;
    }

    private function checkModule(): void
    {
        if (!Loader::includeModule('bendersay.entityadmin')) {
            throw new \Bitrix\Main\SystemException(
                Loc::getMessage('BENDERSAY_ENTITYADMIN_MODULE_NOT_INSTALLED') ?: 'Module not installed'
            );
        }
    }
}
