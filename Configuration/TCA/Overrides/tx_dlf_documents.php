<?php
defined('TYPO3') or die();

/* make tstamp accessible in extbase model */
$GLOBALS['TCA']['tx_dlf_documents']['columns']['tstamp'] = array (
      'config' => array (
          'type' => 'input',
          'renderType' => 'inputDateTime',
          'eval' => 'datetime'
      )
);
