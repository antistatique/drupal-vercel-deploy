<?php

namespace Drupal\Tests\vercel_deploy\Functional;

use Drupal\Tests\BrowserTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests vercel_deploy toolbar functionality.
 *
 * The toolbar module is an optional dependency of vercel_deploy, only needed
 * for the "Vercel Deploy" toolbar button. It is deprecated since Drupal 11.5
 * and enabling it triggers the "The module 'toolbar' is deprecated."
 * deprecation, ignored by the drupal.org GitLab CI through the project
 * .deprecation-ignore.txt file.
 *
 * @see https://www.drupal.org/node/3223395#s-toolbar
 *
 * @group vercel_deploy
 * @group vercel_deploy_functional
 */
#[Group('vercel_deploy')]
#[Group('vercel_deploy_functional')]
#[RunTestsInSeparateProcesses]
class ToolbarTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['toolbar', 'vercel_deploy'];

  /**
   * Tests that the toolbar button is visible.
   */
  public function testButtonVisible(): void {
    // A user with Vercel Deploy permissions should see the button.
    $developer = $this->drupalCreateUser([
      'access toolbar',
      'access vercel deploy-hook',
      'see vercel deploy-hook button toolbar',
    ]);
    $this->drupalLogin($developer);

    $this->drupalGet('');
    $this->assertSession()->elementContains('css', '#toolbar-administration', '/admin/config/development/vercel-deploy');
  }

  /**
   * Tests that the toolbar button works.
   */
  public function testButtonVisit(): void {
    $developer = $this->drupalCreateUser([
      'access toolbar',
      'access vercel deploy-hook',
      'see vercel deploy-hook button toolbar',
    ]);
    $this->drupalLogin($developer);
    $this->drupalGet('');

    // Click the button.
    $this->clickLink('Vercel Deploy');
    $this->assertSession()->pageTextContains('Are you sure you want to initialize a new Vercel Deployment?');
  }

  /**
   * Tests that the toolbar button is not visible without proper permissions.
   */
  public function testButtonNotVisible(): void {
    // First, a user without Vercel Deploy permission should not see the button.
    $editor = $this->drupalCreateUser([
      'access toolbar',
    ]);
    $this->drupalLogin($editor);
    $this->drupalGet('');
    $this->assertSession()->pageTextNotContains('Vercel Deploy');
    $this->assertSession()->elementNotContains('css', '#toolbar-administration', '/admin/config/development/vercel-deploy');

    // Then, a user with only a subset of Vercel Deploy permission
    // should not see the button.
    $editor = $this->drupalCreateUser([
      'access toolbar',
      'see vercel deploy-hook button toolbar',
    ]);
    $this->drupalLogin($editor);
    $this->drupalGet('');
    $this->assertSession()->elementNotContains('css', '#toolbar-administration', '/admin/config/development/vercel-deploy');

    // Then, a user with only a subset of Vercel Deploy permission
    // should not see the button.
    $editor = $this->drupalCreateUser([
      'access toolbar',
      'access vercel deploy-hook',
    ]);
    $this->drupalLogin($editor);
    $this->drupalGet('');
    $this->assertSession()->elementNotContains('css', '#toolbar-administration', '/admin/config/development/vercel-deploy');
  }

}
