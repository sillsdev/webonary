<?php

namespace SIL\Tests\Webonary;

use SIL\Webonary\Admin;
use WP_UnitTestCase;

class AdminTest extends WP_UnitTestCase
{
	private ?string $request_uri;

	public function setUp(): void
	{
		parent::setUp();

		$this->request_uri = $_SERVER['REQUEST_URI'] ?? null;
	}

	public function tearDown(): void
	{
		parent::tearDown();

		if (isset($this->request_uri))
			$_SERVER['REQUEST_URI'] = $this->request_uri;
		else
			unset($_SERVER['REQUEST_URI']);
	}

	public function testRestrictCopyrightPage()
	{
		global $wpdb;
		$user = get_user_by('id', 1);
		$post_id = self::factory()->post->create(['post_author' => 1]);

		$all_caps = [
			'moderate_comments' => true,
			'manage_categories' => true,
			'manage_links' => true,
			'upload_files' => true,
			'unfiltered_html' => true,
			'edit_posts' => true,
			'edit_others_posts' => true,
			'edit_published_posts' => true,
			'publish_posts' => true,
			'edit_pages' => true,
			'read' => true,
			'level_7' => true,
			'level_6' => true,
			'level_5' => true,
			'level_4' => true,
			'level_3' => true,
			'level_2' => true,
			'level_1' => true,
			'level_0' => true,
			'edit_others_pages' => true,
			'edit_published_pages' => true,
			'publish_pages' => true,
			'delete_pages' => true,
			'delete_others_pages' => true,
			'delete_published_pages' => true,
			'delete_posts' => true,
			'delete_others_posts' => true,
			'delete_published_posts' => true,
			'delete_private_posts' => true,
			'edit_private_posts' => true,
			'read_private_posts' => true,
			'delete_private_pages' => true,
			'edit_private_pages' => true,
			'read_private_pages' => true,
			'wfls_show_login_security' => true,
			'editor' => true,
		];

		$_SERVER['REQUEST_URI'] = '/';
		Admin::RestrictCopyrightPage($all_caps);
		$this->assertTrue($all_caps['edit_pages']);

		$_SERVER['REQUEST_URI'] = '/wp-admin/post.php';
		Admin::RestrictCopyrightPage($all_caps);
		$this->assertTrue($all_caps['edit_pages']);

		$_GET['post'] = '0';
		Admin::RestrictCopyrightPage($all_caps);
		$this->assertTrue($all_caps['edit_pages']);

		$_GET['post'] = '9999999';
		Admin::RestrictCopyrightPage($all_caps);
		$this->assertTrue($all_caps['edit_pages']);

		$_GET['post'] = (string)$post_id;
		Admin::RestrictCopyrightPage($all_caps);
		$this->assertTrue($all_caps['edit_pages']);

		$post_id = self::factory()->post->create(['post_author' => 1, 'post_title' => 'Copyright Page']);



		$_GET['post'] = (string)$post_id;
		Admin::RestrictCopyrightPage($all_caps);
		$this->assertTrue($all_caps['edit_pages']);

		$site = get_blog_details();
		$sql = <<<SQL
INSERT INTO {$wpdb->base_prefix}links (link_url, link_name, link_updated)
VALUES ('$site->path', 'path', CURRENT_TIMESTAMP)
SQL;
		$wpdb->query($sql);

		$all_caps = Admin::CheckAdminPermission($all_caps);
		$this->assertFalse($all_caps['edit_pages']);
	}
}
