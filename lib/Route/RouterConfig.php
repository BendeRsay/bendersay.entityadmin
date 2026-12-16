<?php

/**
 * Регистрирует маршруты D7-контроллеров модуля в ядре Битрикс.
 *
 * ВАЖНО: это НЕ Symfony-роутер и у \Bitrix\Main\Router\Router нет публичного match().
 * Ядро само подключает этот файл: при разборе адреса Manager сканирует все
 * установленные модули и выполняет /local/modules/<модуль>/lib/Route/RouterConfig.php,
 * если такой файл существует. Внутри него доступен объект $router
 * (\Bitrix\Main\Router\Router) с методами add(), setPrefix(), rewrite() и т.д.
 *
 * Ссылка на документацию: https://docs.1c-bitrix.ru/aabooks/d7/router.php/
 */

/** @var \Bitrix\Main\Router\Router $router — передаётся ядром автоматически */

// Namespace контроллеров модуля (PSR-4: Bendersay\Entityadmin\...).
$controllerNamespace = 'Bendersay\\Entityadmin\\Controller';

// Маршрут для AJAX-экшена контроллера.
// Примечание: для Engine\Controller роутинг не обязателен — ядро маршрутизирует
// запросы по схеме /bitrix/admin/bendersay_entityadmin_ajax.php/<controller>/<action>.
// Этот маршрут добавлен как пример "красивого" URL:
//   POST /local/app/entityadmin/entity/list -> EntityController::listAction()
$router->add(
    'bendersay_entityadmin_entity_list',
    '/entityadmin/entity/list',
    [
        'controller' => $controllerNamespace . '\\Admin\\EntityController',
        'action' => 'list',
    ]
);
