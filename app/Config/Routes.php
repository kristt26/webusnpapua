<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('berita', 'Home::berita');
$routes->get('detail_berita/(:num)', 'Home::detail_berita/$1');
$routes->get('sambutan_rektor', 'Home::sambutan');
$routes->get('sejarah', 'Home::sejarah');
$routes->get('daftar_testimoni', 'Testimoni::index');
$routes->post('simpan_testimoni', 'Testimoni::simpan');
$routes->get('visi_misi', 'Home::visi_misi');
$routes->get('detail_pengumuman/(:num)', 'Home::detail_pengumuman/$1');
$routes->get('contact', 'Home::contact');
$routes->get('auth', 'Auth::index');
$routes->add('auth/login', 'Auth::login');
$routes->add('auth/logout', 'Auth::logout');
$routes->get('/page', 'Home::page');
$routes->get('hal', 'Home::Pages');
// $routes->group('pages', function($routestes){

// });

$routes->group('admin', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'Admin\Home::index');
    $routes->group('slide', function($item){
        $item->get('/', 'Admin\Slide::index');
        $item->get('read', 'Admin\Slide::read');
        $item->post('post', 'Admin\Slide::post');
        $item->put('put', 'Admin\Slide::put');
        $item->delete('delete/(:num)', 'Admin\Slide::delete/$1');
    });
    $routes->group('galeri', function($item){
        $item->get('/', 'Admin\Galery::index');
        $item->get('read', 'Admin\Galery::read');
        $item->post('post', 'Admin\Galery::post');
        $item->put('put', 'Admin\Galery::put');
        $item->delete('delete/(:num)', 'Admin\Galery::delete/$1');
    });
    $routes->group('berita', function($item){
        $item->get('/', 'Admin\Berita::index');
        $item->get('read', 'Admin\Berita::read');
        $item->post('post', 'Admin\Berita::post');
        $item->put('put', 'Admin\Berita::put');
        $item->delete('delete/(:num)', 'Admin\Berita::delete/$1');
    });
    $routes->group('kerjasama', function($item){
        $item->get('/', 'Admin\Kerjasama::index');
        $item->get('read', 'Admin\Kerjasama::read');
        $item->post('post', 'Admin\Kerjasama::post');
        $item->put('put', 'Admin\Kerjasama::put');
        $item->delete('delete/(:num)', 'Admin\Kerjasama::delete/$1');
    });
    $routes->group('sambutan', function($item){
        $item->get('/', 'Admin\Sambutan::index');
        $item->get('read', 'Admin\Sambutan::read');
        $item->post('post', 'Admin\Sambutan::post');
        $item->put('put', 'Admin\Sambutan::put');
        $item->delete('delete/(:num)', 'Admin\Sambutan::delete/$1');
    });
    $routes->group('prodi', function($item){
        $item->get('/', 'Admin\Prodi::index');
        $item->get('read', 'Admin\Prodi::read');
        $item->post('post', 'Admin\Prodi::post');
        $item->put('put', 'Admin\Prodi::put');
        $item->delete('delete/(:num)', 'Admin\Prodi::delete/$1');
    });
    $routes->group('tentang', function($item){
        $item->get('/', 'Admin\Tentang::index');
        $item->get('read', 'Admin\Tentang::read');
        $item->post('post', 'Admin\Tentang::post');
        $item->put('put', 'Admin\Tentang::put');
        $item->delete('delete/(:num)', 'Admin\Tentang::delete/$1');
    });
    $routes->group('pmb', function($item){
        $item->get('/', 'Admin\Pmb::index');
        $item->get('read', 'Admin\Pmb::read');
        $item->post('post', 'Admin\Pmb::post');
        $item->put('put', 'Admin\Pmb::put');
        $item->delete('delete/(:num)', 'Admin\Pmb::delete/$1');
    });
    $routes->group('video', function($item){
        $item->get('/', 'Admin\Video::index');
        $item->get('read', 'Admin\Video::read');
        $item->post('post', 'Admin\Video::post');
        $item->put('put', 'Admin\Video::put');
        $item->delete('delete/(:num)', 'Admin\Video::delete/$1');
    });
    $routes->group('pengumuman', function($item){
        $item->get('/', 'Admin\Pengumuman::index');
        $item->get('read', 'Admin\Pengumuman::read');
        $item->post('post', 'Admin\Pengumuman::post');
        $item->put('put', 'Admin\Pengumuman::put');
        $item->delete('delete/(:num)', 'Admin\Pengumuman::delete/$1');
    });
    $routes->group('pengajar', function($item){
        $item->get('/', 'Admin\Pengajar::index');
        $item->get('read', 'Admin\Pengajar::read');
        $item->post('post', 'Admin\Pengajar::post');
        $item->put('put', 'Admin\Pengajar::put');
        $item->delete('delete/(:num)', 'Admin\Pengajar::delete/$1');
    });
    $routes->group('testimoni', function($item){
        $item->get('/', 'Admin\Testimoni::index');
        $item->get('read', 'Admin\Testimoni::read');
        $item->post('post', 'Admin\Testimoni::post');
        $item->put('put', 'Admin\Testimoni::put');
        $item->delete('delete/(:num)', 'Admin\Testimoni::delete/$1');
    });
});
