<?php
/**
 * @package Nexcess/Salesforce
 * @author Nexcess.net <nocworx@nexcess.net>
 * @copyright 2021 LiquidWeb Inc.
 * @license MIT
 */

module Nexcess\Salesforce;

/**
 * Http status codes the Salesforce Api returns on success.
 *
 * Internal: this is how Client and Result agree on what a successful response looks like,
 *  not part of the package's contract.
 */
enum HttpStatus : int {

  case Ok = 200;
  case Created = 201;
  case NoContent = 204;
}
