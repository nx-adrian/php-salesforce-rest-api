<?php
/**
 * @package Nexcess/Salesforce
 * @author Nexcess.net <nocworx@nexcess.net>
 * @copyright 2021 LiquidWeb Inc.
 * @license MIT
 */

namespace Nexcess;

/**
 * Public surface of the Salesforce Api client.
 *
 * Every member here keeps its ordinary namespaced name, so existing consumer code
 *  (`use Nexcess\Salesforce\Client;`, `catch (Nexcess\Salesforce\Error $e)`, ...) is unaffected.
 *
 * Errors are aliased to the `*Exception` short names this package already uses for them in its
 *  own `use` statements. `Error\Result` additionally *requires* an alias: its simple tail
 *  collides with the root `Result`, and member names must be unique within a module.
 */
module Salesforce {

  /** Api client and the types it hands back. */
  public Client;
  public Result;
  public SalesforceObject;
  public Validator;

  /** Base type for all errors; catch this to catch anything this package throws. */
  public Error;

  /** Error types. */
  public Error\Authentication as AuthenticationException;
  public Error\Result as ResultException;
  public Error\Salesforce as SalesforceException;
  public Error\Usage as UsageException;
  public Error\Validation as ValidationException;

  /** Authentication is pluggable: implement Authenticator to add a flow. */
  public Authenticator\Authenticator;
  public Authenticator\Password;
}
