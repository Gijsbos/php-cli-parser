<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIParser;

/**
 * CommandLineParser
 */
class CommandLineParser
{
    const TYPE_COMMAND = 0;
    const TYPE_FLAG = 1;
    const TYPE_OPTION = 2;

    /**
     * __construct
     */
    public function __construct()
    {
        
    }

    /**
     * parseCommands
     */
    public function parseCommands(string $commandString) : Command
    {
        // Prepare spaces within quotes
        $commands = replace_enclosed_quotes($commandString, " ", "0xE3");

        // Explode commands
        $explode = array_filter(explode(" ", $commands), 'strlen');
        
        // Set args
        $args = [];
        $flags = [];
        $options = [];
        $pointer = null;
        $lastValue = null;
        $lastType = null;
        
        // Iterate
        foreach($explode as $i => $fragment)
        {
            // Return space character
            $fragment = str_replace("0xE3", " ", $fragment);
            
            // Unwrap
            $fragment = is_wrapped_in_quotes($fragment) ? unwrap_quotes($fragment) : $fragment;
            
            // Flags
            $isFlag = str_starts_with($fragment, "-") && !str_starts_with($fragment, "--");
            $isOption = str_starts_with($fragment, "--");
            $isOther = !$isFlag && !$isOption;

            // New command
            if($isOther)
            {
                // Flag argument
                if($lastType === self::TYPE_FLAG)
                {
                    $flags[$lastValue] = $fragment;
                }

                // Option argument
                else if($lastType === self::TYPE_OPTION)
                {
                    $options[$lastValue] = $fragment;
                }

                // Command argument 
                else if($lastType === self::TYPE_COMMAND)
                {
                    $options[$lastValue] = $fragment;
                }

                // New command
                else
                {
                    $args[] = $lastValue = $fragment;
                }
            }

            // Is flag
            else if($isFlag)
            {
                $flag = $lastValue = substr($fragment, strpos($fragment, "-") + 1);

                // Init value as empty string
                $flags[$flag] = "";

                // Set pointer
                $pointer = &$flags[$flag];

                // Set last type
                $lastType = self::TYPE_FLAG;
            }

            // Is option
            else if($isOption)
            {
                $option = $lastValue = substr($fragment, strpos($fragment, "--") + 2);

                // Init value as empty string
                $options[$option] = "";

                // Set pointer
                $pointer = &$options[$option];

                // Set last type
                $lastType = self::TYPE_OPTION;
            }
            else
            {
                $lastValue = null;
            }
        }
        
        // Create command
        $command = new Command($args, $flags, $options);

        // Set input
        $command->setInput($commandString);

        // Return
        return $command;
    }

    /**
     * parse
     */
    public static function parse(string $commands) : Command
    {
        return (new self())->parseCommands($commands);
    }

    /**
     * parseArgv
     */
    public function parseArgvCommands(array $argv, int $offset = 0) : Command
    {
        // Map items
        $argv = array_map(function($item) {
            return str_contains($item, " ") ? sprintf("\"%s\"", $item) : $item;
        }, $argv);

        // Allow removing arguments for cli
        $argv = array_slice($argv, $offset);
        
        // Turn into string
        $commands = implode(" ", $argv);

        // Return command
        return $this->parseCommands($commands);
    }

    /**
     * parseArgv
     */
    public static function parseArgv(array $argv, int $offset = 0) : Command
    {
        return (new self())->parseArgvCommands($argv, $offset);
    }
}