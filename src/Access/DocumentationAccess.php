<?php

namespace Drupal\adcetera_drupal\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Restricts the documentation routes to sites where they are configured.
 *
 * Drupal hides menu links whose route is not accessible, so this also controls
 * whether the links are shown under "Help" in the administration menu.
 */
class DocumentationAccess implements ContainerInjectionInterface {

  /**
   * The config factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * DocumentationAccess constructor.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory.
   */
  public function __construct(ConfigFactoryInterface $config_factory) {
    $this->configFactory = $config_factory;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('config.factory')
    );
  }

  /**
   * Allows access when a documentation package has been set.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function documentation(): AccessResultInterface {
    return $this->allowedIfConfigured('documentation_package');
  }

  /**
   * Allows access when a style guide has been uploaded.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function styleGuide(): AccessResultInterface {
    return $this->allowedIfConfigured('styleguide');
  }

  /**
   * Allows access when the given setting has a value.
   *
   * @param string $key
   *   The key in adcetera_drupal.settings.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result, which varies by the module's settings.
   */
  protected function allowedIfConfigured(string $key): AccessResultInterface {
    $config = $this->configFactory->get('adcetera_drupal.settings');

    return AccessResult::allowedIf(!empty($config->get($key)))
      ->addCacheableDependency($config);
  }

}
