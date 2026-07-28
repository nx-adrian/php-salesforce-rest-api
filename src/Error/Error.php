<?php
/**
 * @package Nexcess/Salesforce
 * @author Nexcess.net <nocworx@nexcess.net>
 * @copyright 2021 LiquidWeb Inc.
 * @license MIT
 */

module Nexcess\Salesforce::Error;

use Throwable;

/**
 * Base type for all php-salesforce-rest-api errors.
 *
 * Catch this to catch anything this package throws.
 */
interface Error extends Throwable {}
