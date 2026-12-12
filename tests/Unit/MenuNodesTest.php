<?php

namespace Csgt\Utils\Tests\Unit;

use Csgt\Utils\Menu;
use Csgt\Utils\Tests\TestCase;
use Illuminate\Support\Facades\Route;

class MenuNodesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/users', fn () => '')->name('catalogs.users.index');
        Route::get('/roles', fn () => '')->name('catalogs.roles.index');
        Route::get('/home', fn () => '')->name('home.index');
        app('router')->getRoutes()->refreshNameLookups();
    }

    private function items()
    {
        return collect([
            ['name' => 'Inicio', 'route' => 'home.index', 'icon' => 'fas fa-home', 'parent_route' => null, 'has_children' => 0],
            ['name' => 'Catálogos', 'route' => 'catalogs', 'icon' => '', 'parent_route' => null, 'has_children' => 1],
            ['name' => 'Usuarios', 'route' => 'catalogs.users.index', 'icon' => '', 'parent_route' => 'catalogs', 'has_children' => 0],
            ['name' => 'Roles', 'route' => 'catalogs.roles.index', 'icon' => '', 'parent_route' => 'catalogs', 'has_children' => 0],
        ]);
    }

    public function test_tree_nests_children_with_urls_on_leaves_only()
    {
        $tree = Menu::tree($this->items(), null);

        $this->assertCount(2, $tree);
        $this->assertSame('Inicio', $tree[0]['label']);
        $this->assertSame('fas fa-home', $tree[0]['icon']);
        $this->assertSame(route('home.index'), $tree[0]['url']);
        $this->assertSame([], $tree[0]['children']);
        $this->assertNull($tree[1]['url']);
        $this->assertSame(['Usuarios', 'Roles'], array_column($tree[1]['children'], 'label'));
        $this->assertSame(route('catalogs.users.index'), $tree[1]['children'][0]['url']);
    }

    public function test_tree_marks_only_the_selected_leaf_and_its_ancestors_active()
    {
        $tree = Menu::tree($this->items(), 'catalogs.roles.index');

        $this->assertFalse($tree[0]['active']);
        $this->assertTrue($tree[1]['active']);
        $this->assertFalse($tree[1]['children'][0]['active']);
        $this->assertTrue($tree[1]['children'][1]['active']);
    }

    public function test_tree_returns_names_unescaped_as_plain_strings()
    {
        $items = collect([['name' => '<b>x</b>', 'route' => 'home.index', 'icon' => '', 'parent_route' => null, 'has_children' => 0]]);

        $this->assertSame('<b>x</b>', Menu::tree($items, null)[0]['label']);
    }

    public function test_tree_of_an_empty_collection_is_empty()
    {
        $this->assertSame([], Menu::tree(collect(), null));
    }

    public function test_nodes_is_empty_for_guests()
    {
        $this->assertSame([], Menu::nodes());
    }
}
