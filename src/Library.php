<?php

/**
 * print_key_value_spacing
 *  prints a key and value with an equal amount of space in between given the total maxCharacterSpace;
 * 
 * Tabs always end up at multiples of 4
 */
if(!function_exists('print_key_value_spacing'))
{
    function print_key_value_spacing(string $key, string $value, int $maxCharacterSpace, int $tabIsSpaces = 8, null|callable $keySanitizer = null)
    {
        if($maxCharacterSpace === 0)
            $commandDescriptionTabs = "";
        else
        {
            $maxCharacterSpace = ceil($maxCharacterSpace / $tabIsSpaces) * $tabIsSpaces;
            $keyLength = strlen(!is_null($keySanitizer) ? $keySanitizer($key) : $key);
            $delta = $maxCharacterSpace - $keyLength;
            $numberOfTabs = intval(ceil($delta/$tabIsSpaces));
            $commandDescriptionTabs = str_repeat("\t", $numberOfTabs);
        }
        return "{$key}{$commandDescriptionTabs}{$value}";
    }
}