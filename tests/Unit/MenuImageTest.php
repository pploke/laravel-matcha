<?php

namespace Tests\Unit;

use App\Support\MenuImage;
use Tests\TestCase;

class MenuImageTest extends TestCase
{
    public function test_local_menu_photo_is_found_by_product_name(): void
    {
        $url = MenuImage::fromMenu('Signature Authentic Matcha Latte');

        $this->assertNotNull($url);
        $this->assertStringContainsString('authentic-matcha-latte.jpg', $url);
    }

    public function test_existing_local_path_is_returned_as_asset(): void
    {
        $url = MenuImage::resolve('images/menu/original-usucha.jpg');

        $this->assertNotNull($url);
        $this->assertStringContainsString('images/menu/original-usucha.jpg', $url);
    }

    public function test_example_com_placeholder_is_ignored(): void
    {
        $this->assertNull(MenuImage::resolve('https://example.com/matcha.jpg'));
    }

    public function test_unknown_product_has_no_photo(): void
    {
        $this->assertNull(MenuImage::fromMenu('Minuman yang tidak ada di menu'));
    }
}
