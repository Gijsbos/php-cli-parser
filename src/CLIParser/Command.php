<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIParser;

use Exception;

/**
 * Command
 */
class Command
{
    public $args;
    public $flags;
    public $options;
    public $input;

    /**
     * __construct
     */
    public function __construct(array $args = [], array $flags = [], array $options = [])
    {
        $this->args = $args;
        $this->flags = $flags;
        $this->options = $options;
        $this->input = "";
    }

    /**
     * getArgs
     */
    public function getArgs() : array
    {
        return $this->args;
    }

    /**
     * setArgs
     */
    public function setArgs(array $args)
    {
        $this->args = $args;
        reset($this->args);
    }

    /**
     * getNextArg
     */
    public function getNextArg()
    {
        $current = current($this->args);
        next($this->args);
        return $current;
    }

    /**
     * getPrevArg
     */
    public function getPrevArg()
    {
        if(count($this->args) == 1)
            reset($this->args);
        else
            prev($this->args);

        $current = current($this->args);

        return $current;
    }

    /**
     * hasArg
     */
    public function hasArg(string $arg)
    {
        return count($this->args) && in_array($arg, $this->args);
    }

    /**
     * hasArgs
     */
    public function hasArgs()
    {
        return count($this->args) > 0;
    }

    /**
     * getFlags
     */
    public function getFlags() : array
    {
        return $this->flags;
    }

    /**
     * hasFlags
     */
    public function hasFlags() : bool
    {
        return count($this->flags) > 0;
    }

    /**
     * hasFlag
     */
    public function hasFlag(string $flag) : bool
    {
        return array_key_exists($flag, $this->flags) !== false;
    }

    /**
     * setFlags
     */
    public function setFlags(array $flags) : void
    {
        $this->flags = $flags;
    }

    /**
     * addFlag
     */
    public function addFlag(string $flag, $value = "") : void
    {
        $this->flags[$flag] = $value;
    }

    /**
     * getFlag
     */
    public function getFlag(string $flag, null|bool|Exception $throws = null)
    {
        $value = @$this->flags[$flag];

        if($value !== null)
            return $value;

        if($throws !== null)
            throw is_object($throws) ? $throws : new Exception("Command flag $flag missing");

        return $value;
    }

    /**
     * hasOptions
     */
    public function hasOptions() : bool
    {
        return count($this->options) > 0;
    }

    /**
     * getOptions
     */
    public function getOptions() : array
    {
        return $this->options;
    }

    /**
     * addOption
     */
    public function addOption(string $option, $value = "") : void
    {
        $this->options[$option] = $value;
    }

    /**
     * getOption
     */
    public function getOption(string $option, null|bool|Exception $throws = null)
    {
        $value = @$this->options[$option];

        if($value !== null)
            return $value;

        if($throws !== null)
            throw is_object($throws) ? $throws : new Exception("Command option $option missing");

        return $value;
    }

    /**
     * getOptionArray
     */
    public function getOptionArray(array $options, null|bool|Exception $throws = null)
    {
        foreach($options as $option)
            if(array_key_exists($option, $this->options))
                return $this->options[$option];

        if($throws !== null)
            throw is_object($throws) ? $throws : new Exception("Command option ".implode("|", $options)." missing");

        return null;
    }

    /**
     * hasOption
     */
    public function hasOption(string $option) : bool
    {
        return $this->getOption($option) !== null;
    }

    /**
     * getOptionArray
     */
    public function hasOptionArray(array $options) : bool
    {
        foreach($options as $option)
            if(array_key_exists($option, $this->options))
                return true;

        return false;
    }

    /**
     * setOptions
     */
    public function setOptions(array $options) : void
    {
        $this->options = $options;
    }

    /**
     * setOption
     */
    public function setOption(string $option, string $value) : void
    {
        $this->options[$option] = $value;
    }

    /**
     * getInput
     */
    public function getInput()
    {
        return $this->input;
    }

    /**
     * hasInput
     */
    public function hasInput()
    {
        return strlen($this->input) > 0;
    }

    /**
     * setInput
     */
    public function setInput(string $input)
    {
        $this->input = $input;
    }

    /**
     * isEmpty
     */
    public function isEmpty() : bool
    {
        return count($this->args) == 0 && count($this->flags) == 0 && count($this->options) == 0;
    }

    /**
     * create
     */
    public static function create(array $args) : Command
    {
        return new Command($args);
    }
}