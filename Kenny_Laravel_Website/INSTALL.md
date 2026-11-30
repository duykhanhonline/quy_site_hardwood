# Kenny Stairs & Railings Laravel website

This package integrates the existing black-and-gold design into your existing Laravel application. It contains a Blade page, CSS, JavaScript and five project images. The gallery supports filters and enlarged photos. Quote requests open a text-message draft addressed to 647-828-9899. Visitors send the draft in their own messaging app. Calls use a telephone link.

## Install with SFTP

1. Connect to your server with the SFTP settings you already have. Locate the Laravel project folder containing artisan, resources, routes and public. The login directory can differ from the Laravel project folder.
2. Download a backup of routes/web.php and any destination files that already exist.
3. Merge the package resources folder into the project resources folder. The resulting template path is resources/views/kenny/home.blade.php.
4. Merge the package public folder into the project public folder. The resulting asset folder is public/kenny-website. Retain the existing public/index.php and server configuration.
5. Open routes-to-merge.txt and add its preview route to the existing routes/web.php before a catch-all route. That text file contains snippets for a developer to merge. Retain the other existing routes.
6. If routes are cached, the server administrator can run php artisan route:clear from the project directory. SFTP access alone might not include command access.
7. Open https://kennystairs-railings.com/kenny-design-preview. This preview path is available to visitors unless your server already restricts it. Check the images, gallery filters, enlarged photo close button, phone link and text-message draft on desktop and mobile. Verify the phone number and service descriptions.
8. To launch, replace the existing GET / route with the homepage snippet. Preserve the old homepage route name if the rest of the application uses it. Remove the preview route after launch.
9. If production uses cached routes and views, ask the administrator to run php artisan route:cache and php artisan view:clear after merging the change. Check the homepage and existing service/contact links after deployment.

## Editing

Edit text and images in resources/views/kenny/home.blade.php. Replace photos in public/kenny-website/assets and update the corresponding image paths and descriptions. Colors and responsive layouts are in public/kenny-website/style.css. Gallery and text-draft behavior are in public/kenny-website/site.js.

## Scope and verification

This is a Laravel integration package for the existing application. It assumes Laravel Blade views and routes/web.php are available. It uses standard view and asset helpers, a closure GET route, and directly served assets. Asset installation requires no frontend build step or database migration. It has no Laravel framework, vendor dependencies or server credentials bundled.

The source design's gallery filtering, enlarged-photo dialog and service selection were checked in a browser before conversion. The converted package was checked for JavaScript syntax, complete image and asset references, and valid internal section targets. PHP and Composer are unavailable in the preparation environment, so Blade compilation, route execution and compatibility with the server's Laravel version await verification in the existing application. The existing server application and homepage route have not been inspected. Deployment requires integration with those files.

The quote form opens an SMS draft. Email delivery, file uploads and an admin editing dashboard require additional implementation if requested.

## Rollback

Restore the backed-up homepage route, then refresh the route cache if used. Remove the added preview route. The design assets can remain while the original homepage is restored.
