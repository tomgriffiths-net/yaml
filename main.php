<?php
/**
 * Reads and writes YAML using the symfony/yaml library, version 7.4 LTS (MIT licence, see files/SOURCE.md).
 * Replaces the symfony_yaml_container package, with the same methods.
 */
class yaml{
    //public static function command($line):void{}
    public static function init():void{
        // symfony/yaml and its two small dependencies, loaded without Composer.
        spl_autoload_register(function(string $class):void{
            foreach(['Symfony\\Component\\Yaml\\' => 'symfony-yaml', 'Symfony\\Polyfill\\Ctype\\' => 'symfony-polyfill-ctype'] as $prefix => $dir){
                if(str_starts_with($class, $prefix)){
                    $file = __DIR__ . '/files/' . $dir . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
                    if(is_file($file)){
                        require $file;
                    }
                    return;
                }
            }
        });

        // Functions can't be autoloaded. Both files only define functions PHP doesn't already have.
        require_once __DIR__ . '/files/symfony-deprecation-contracts/function.php';
        require_once __DIR__ . '/files/symfony-polyfill-ctype/bootstrap.php';
    }

    /**
     * Parses a YAML file into a PHP value.
     *
     * Usage:
     *
     *     $array = yaml::parseFile('config.yml');
     *     print_r($array);
     *
     * @param string                     $filename The path to the YAML file to be parsed
     * @param int-mask-of<\Symfony\Component\Yaml\Yaml::PARSE_*> $flags A bit field of PARSE_* constants to customize the YAML parser behavior
     * @return mixed The YAML converted to a PHP value, or false if the file can't be read or is not valid YAML
     */
    public static function parseFile(string $filename, int $flags=0):mixed{
        try{
            return \Symfony\Component\Yaml\Yaml::parseFile($filename, $flags);
        }
        catch(\Symfony\Component\Yaml\Exception\ParseException $e){
            mklog(0, 'Invalid YAML: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Parses YAML into a PHP value.
     *
     *  Usage:
     *  <code>
     *   $array = yaml::parse(file_get_contents('config.yml'));
     *   print_r($array);
     *  </code>
     *
     * @param string                     $input A string containing YAML
     * @param int-mask-of<\Symfony\Component\Yaml\Yaml::PARSE_*> $flags A bit field of PARSE_* constants to customize the YAML parser behavior
     * @return mixed The YAML converted to a PHP value, or false if it is not valid YAML
     */
    public static function parse(string $input, int $flags=0):mixed{
        try{
            return \Symfony\Component\Yaml\Yaml::parse($input, $flags);
        }
        catch(\Symfony\Component\Yaml\Exception\ParseException $e){
            mklog(0, 'Invalid YAML: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Dumps a PHP value to a YAML string.
     *
     * The dump method, when supplied with an array, will do its best
     * to convert the array into friendly YAML.
     *
     * @param mixed                     $input  The PHP value
     * @param int                       $inline The level where you switch to inline YAML
     * @param int                       $indent The amount of spaces to use for indentation of nested nodes
     * @param int-mask-of<\Symfony\Component\Yaml\Yaml::DUMP_*> $flags A bit field of DUMP_* constants to customize the dumped YAML string
     * @return string|false The YAML, or false if the value can't be written as YAML
     */
    public static function dump(mixed $input, int $inline=PHP_INT_MAX, int $indent=2, int $flags=\Symfony\Component\Yaml\Yaml::DUMP_EMPTY_ARRAY_AS_SEQUENCE):string|false{
        try{
            return \Symfony\Component\Yaml\Yaml::dump($input, $inline, $indent, $flags);
        }
        catch(\Symfony\Component\Yaml\Exception\ExceptionInterface $e){
            mklog(2, 'Unable to convert to YAML: ' . $e->getMessage());
            return false;
        }
    }
}
