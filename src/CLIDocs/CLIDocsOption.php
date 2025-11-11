<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIDocs;

/**
 * CLIDocsOption
 */
class CLIDocsOption extends CLIDocsArg
{
    public function getFullName()
    {
        $name = $this->getName();
        $depth = $this->getDepth();
        $name = $this->isOptional() ? "--{$name}?" : "--{$name}";
        return $this->getParent()->formatCommand($name, $depth);
    }
    
    public function print(int $maxCharacterSpace)
    {
        if(!$this->getParent()->canPrintDepth($this->getDepth()))
            return false;

        echo(print_key_value_spacing($this->getFullNameWithLeadingSpaces(), $this->getDescription(), $maxCharacterSpace, $this->getParent()->getTabsIsSpaces(), CommandLineDocs::colorCodeKeySanitizer()) . "\n");
    }
}