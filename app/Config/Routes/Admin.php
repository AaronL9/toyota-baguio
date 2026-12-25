<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');

$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('login', 'Admin\Auth::index');
    $routes->post('login', 'Admin\Auth::login');
});

$routes->group('admin', ['filter' => 'adminlogin'], function ($routes) {
    $routes->get('/', 'Admin\Home::index');

    $routes->get('default', "Admin\Home::noModules");
    $routes->get('dashboard', "Admin\Dashboard::index");
    $routes->put('dashboard', "Admin\Dashboard::changeStatus");

    // Vehicles
    $routes->get('vehicles', "Admin\Vehicle::index");
    $routes->put('vehicles/(:segment)', 'Admin\Vehicle::update/$1');

    $routes->get('vehicles/new', "Admin\Vehicle::new");
    $routes->get('vehicles/edit/(:segment)', "Admin\Vehicle::edit/$1");

    // Vehicles Gallery
    $routes->get('vehicles/(:segment)/gallery', 'Admin\VehicleGallery::index/$1');
    $routes->post('vehicles/(:segment)/gallery', 'Admin\VehicleGallery::create/$1');

    // Variants
    $routes->get('vehicles/(:segment)/variants', 'Admin\Variant::index/$1');

    // Variant Photo
    $routes->put('vehicles/(:num)/variants/(:num)/photos/order', 'Admin\VariantPhoto::reorder/$1/$2');
    $routes->get('vehicles/(:segment)/variants/(:segment)/photos', 'Admin\VariantPhoto::index/$1/$2');
    $routes->get('vehicles/(:segment)/variants/(:segment)/photos/(:segment)', 'Admin\VariantPhoto::edit/$3');
    $routes->put('vehicles/(:segment)/variants/(:segment)/photos/(:segment)', 'Admin\VariantPhoto::update/$1/$2/$3');
    $routes->delete('vehicles/(:segment)/variants/(:segment)/photos/(:segment)', 'Admin\VariantPhoto::delete/$1/$2/$3');

    $routes->get('banners', "Admin\Banner::index");
    $routes->post('banners', "Admin\Banner::create");
    $routes->delete('banners/(:segment)', "Admin\Banner::delete/$1");
    $routes->get('banners/new', "Admin\Banner::new");

    $routes->get('employees', "Admin\Employee::index");
    $routes->get('employees/new', "Admin\Employee::new");
    $routes->get('employees/(:segment)/edit', "Admin\Employee::edit/$1");
    $routes->get('employees/(:segment)/profile-picture', "Admin\Employee::profilePicture/$1");

    $routes->get('configs', 'Admin\Config::index');
    $routes->get('configs/hero-section', 'Admin\Config::heroSection');

    $routes->get('users', 'Admin\User::index');

    $routes->post('users', 'Admin\User::create');

    $routes->get('users/create', 'Admin\User::new');

    $routes->get('users/(:segment)', 'Admin\User::show/$1');
    $routes->put('users/(:segment)', 'Admin\User::update/$1');
    $routes->delete('users/(:segment)', 'Admin\User::delete/$1');

    $routes->put('users/(:segment)/disable', 'Admin\User::disable/$1');
    $routes->put('users/(:segment)/enable', 'Admin\User::enable/$1');

    $routes->get('users/(:segment)/edit', 'Admin\User::edit/$1');
    $routes->put('users/(:segment)/reset-password', 'Admin\User::resetPassword/$1');

    // Contacts
    $routes->get('configs/contacts', 'Admin\Config::contacts');
    $routes->post('configs/contacts', 'Admin\Config::createContacts');

    $routes->get('configs/contacts/(:segment)/edit', 'Admin\Config::editContacts/$1');
    $routes->put('configs/contacts/(:segment)', 'Admin\Config::updateContacts/$1');
    $routes->delete('configs/contacts/(:segment)', 'Admin\Config::deleteContacts/$1');
    $routes->get('configs/contacts/new', 'Admin\Config::newContacts');

    // Emails
    $routes->get('configs/contacts/emails', 'Admin\Config::emails');
    $routes->post('configs/contacts/emails', 'Admin\Config::createEmails');

    $routes->get('configs/contacts/emails/new', 'Admin\Config::newEmails');

    $routes->get('configs/contacts/emails/(:segment)', 'Admin\Config::editEmails/$1');
    $routes->put('configs/contacts/emails/(:segment)', 'Admin\Config::updateEmails/$1');
    $routes->delete('configs/contacts/emails/(:segment)', 'Admin\Config::deleteEmails/$1');

    // Colors
    $routes->get('admin/colors', 'Admin\Color::index');

    // Photo
    $routes->delete('vehicles/photos/(:segment)', 'Admin\Photo::delete/$1');
});

$routes->group('admin', ['filter' => 'adminPersonal'], function ($routes) {
    $routes->get('myaccount', 'Admin\Account::index');
    $routes->put('account/profile', 'Admin\Account::updateProfile');
    $routes->put('account/password', 'Admin\Account::updatePassword');
    // $routes->get('settings', 'Admin\Auth::myAccount');
});

try {
    $db = \Config\Database::connect();
    $dynamicRoutes = $db->table('vehicles')
        ->where('vehicle_delete', 0)
        ->where('vehicle_inactive', 0)
        ->get()
        ->getResultArray();

    foreach ($dynamicRoutes as $row) {
        $uri = url_title($row['vehicle_title'], '-', true);

        $routes->get($uri, "Vehicle::show/{$row['vehicle_no']}");
        $routes->get("admin/vehicles/{$uri}/new", "Admin\Variant::new/{$row['vehicle_no']}");

        $routes->get("admin/vehicles/{$uri}", "Admin\Variant::index/{$row['vehicle_no']}");
        $routes->post("admin/vehicles/{$uri}", "Admin\Variant::create");

        $routes->get("admin/vehicles/{$uri}/sorting", "Admin\Variant::sorting/{$row['vehicle_no']}");
        $routes->put("admin/vehicles/{$uri}/sorting", "Admin\Variant::updateSorting/{$row['vehicle_no']}");

        $routes->get("admin/vehicles/{$uri}/set-default", "Admin\Variant::defaultVariant/{$row['vehicle_no']}");
        $routes->post("admin/vehicles/{$uri}/set-default", "Admin\Variant::updateDefaultVariant");

        $routes->get("admin/vehicles/{$uri}/(:segment)", "Admin\Variant::edit/$1/{$row['vehicle_no']}");
        $routes->put("admin/vehicles/{$uri}/(:segment)", "Admin\Variant::update/$1/{$row['vehicle_no']}");

        // $routes->get("admin/vehicles/{$uri}/variant/specifications/(:segment)", "Admin\Variant::specifications/$1");
        // $routes->post("admin/vehicles/{$uri}/variant/specifications/(:segment)", "Admin\Variant::specifications/$1");
        $routes->get("admin/vehicles/{$uri}/(:segment)/photos", "Admin\Variant::photos/{$row['vehicle_no']}/$1");
        $routes->get("admin/vehicles/{$uri}/(:segment)/photos/(:segment)", "Admin\Variant::editPhoto/{$row['vehicle_no']}/$1/$2");

        // $routes->get("admin/vehicles/{$uri}/variant/photos", "Admin\Variants::photos");
        $routes->get("admin/vehicles/{$uri}/variant/photo/(:segment)", "Admin\Variants::getPhoto/$1");
        $routes->post("admin/vehicles/{$uri}/variant/photo/(:segment)", "Admin\Variants::postUploadPhoto/$1");
        $routes->delete("admin/vehicles/{$uri}/variant/photo/(:segment)", "Admin\Variants::deleteVariantPhoto/$1");

        $routes->get("admin/vehicles/{$uri}/variant/gallery/(:segment)", "Admin\Variants::getGallery/$1");
        $routes->post("admin/vehicles/{$uri}/variant/gallery/(:segment)", "Admin\Variants::postUploadGallery/$1");
        $routes->delete("admin/vehicles/{$uri}/variant/gallery/(:segment)/(:segment)", "Admin\Variants::deleteGalleryPhoto/$1/$2");
    }
} catch (\Throwable $e) {
    // Silently fail if DB isn't ready (e.g. during migrations)
    log_message('error', 'Dynamic routes failed: ' . $e->getMessage());
}
