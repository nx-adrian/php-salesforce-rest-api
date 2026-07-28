<?php
/**
 * @package Nexcess/Salesforce
 * @author Nexcess.net <nocworx@nexcess.net>
 * @copyright 2021 LiquidWeb Inc.
 * @license MIT
 */

module Nexcess\Salesforce;

/**
 * Datatypes supported when binding parameters into a SOQL query.
 *
 * Backing values are PHP's own `gettype()` strings where one exists, so a value's type can be
 *  inferred with `SoqlType::tryFrom(gettype($value))`. `Decimal` has no `gettype()` equivalent
 *  and must be requested explicitly.
 *
 * @see https://developer.salesforce.com/docs/atlas.en-us.soql_sosl.meta/soql_sosl/sforce_api_calls_soql_select_quotedstringescapes.htm
 */
enum SoqlType : string {

  case String = "string";
  case Integer = "integer";
  case Float = "double";
  case Decimal = "decimal";
  case Boolean = "boolean";
  case Null = "NULL";
}
