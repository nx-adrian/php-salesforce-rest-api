<?php
/**
 * @package Nexcess/Salesforce
 * @author Nexcess.net <nocworx@nexcess.net>
 * @copyright 2021 LiquidWeb Inc.
 * @license MIT
 */

module Nexcess\Salesforce;

use Throwable;

/**
 * Base type for all php-salesforce-rest-api errors.
 */
interface Error extends Throwable {}
