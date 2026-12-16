<?php

/**
 * Регистрирует маршруты D7-контроллеров модуля в ядре Битрикс.
 *
 * ВАЖНО: это НЕ Symfony-роутер и у \Bitrix\Main\Router\Router нет метода match().
 * Ядро само подключает этот файл: при старте (onAfterPrologInit / при разборе
 * адреса) Manager::collectRoutes() сканирует все зарегистрированные модули и
 * выполняет /local/modules/<модуль>/lib/Route/RouterConfig.php, если такой файл
 * существует. Внутри него доступен объект $router (\Bitrix\Main\Router\Router).
 */

use Bitrix\Main\Engine\ControllerLoader;
use Bitrix\Main\Router\Route\HasRouteAction;

/** @var \Bitrix\Main\Router\Router $router — передаётся ядром автоматически */

$moduleNamespace = ControllerLoader::getModuleNamespace('bendersay.entityadmin');

// Пример REST-маршрута: вызывается контроллер через URL вида
// /rest/bendersay.entityadmin/Entity/list.json (или через route из rewrite).
// Для админ-страниц роутинг не обязателен: Engine-контроллеры доступны ядром
// по схеме /bitrix/admin/<module_id>_ajax.php/<controller>/<action> без регистрации.

$router->add(
    'bendersay_entityadmin_entity_list',
    new HasRouteAction(
        $moduleNamespace . '\\Controller\\Admin\\EntityController',
        'list'
    )
);
