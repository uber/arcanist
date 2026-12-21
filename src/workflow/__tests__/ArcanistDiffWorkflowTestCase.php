<?php

final class ArcanistDiffWorkflowTestCase extends PhutilTestCase {

  public function testOnlyProjectConfigCanEnrollRepository() {
    $key = 'uber.differential.github-migration';
    $workflow = new ArcanistDiffWorkflow();
    $config = new ArcanistConfigurationManager();
    $workflow->setConfigurationManager($config);
    $method = new ReflectionMethod($workflow, 'getProjectGitHubMigration');
    $method->setAccessible(true);

    $cases = array(
      array(null, null),
      array('unknown', null),
      array(true, null),
      array('warn', 'warn'),
      array('enforce', 'enforce'),
    );
    foreach ($cases as $case) {
      list($mode, $expected) = $case;
      $settings = ($mode === null) ? array() : array($key => $mode);
      $copy = ArcanistWorkingCopyIdentity::newFromRootAndConfigFile(
        dirname(__FILE__),
        json_encode($settings),
        '.arcconfig');
      $config->setWorkingCopyIdentity($copy);
      $config->setRuntimeConfig($key, $mode === 'enforce' ? 'warn' : 'enforce');
      $this->assertEqual($expected, $method->invoke($workflow));
    }
  }

}
