<?php

class Person
{
    protected $name;
    protected $age;
    protected $login;

    public function __construct($name, $age, $login)
    {
        $this->name  = $name;
        $this->age   = $age;
        $this->login = $login;
    }

    public function __get($name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        return null;
    }

    public function __set($name, $value)
    {
        if ($name === 'age' && ($value < 0 || $value > 130)) {
            throw new InvalidArgumentException("Некорректный возраст: $value");
        }
        $this->$name = $value;
    }

    public function __sleep()
    {
        echo "-- вызван __sleep, сериализуются свойства: name, age, login\n";
        return ['name', 'age', 'login'];
    }

    public function __wakeup()
    {
        echo "-- вызван __wakeup, объект проснулся\n";
        $this->login = ucfirst($this->login);
    }

    public function __toString()
    {
        return "Person(name={$this->name}, age={$this->age}, login={$this->login})";
    }
}

$person = new Person('Иван', 25, 'ivan_petrov');

$str = serialize($person);

echo $str . PHP_EOL;

$str2 = str_replace('ivan_petrov', 'kolya_popov', $str);

$str3 = str_replace('kolya_popov', 'max1987', $str2);

echo $str2 . PHP_EOL;
echo $str3 . PHP_EOL;

$newPerson = unserialize($str2); 

if ($newPerson instanceof Person) {
    echo $newPerson . PHP_EOL;          
    echo $newPerson->login . PHP_EOL;   
    $newPerson->age = 26;               
}

$badPerson = unserialize($str3);
var_dump($badPerson); 



class PeopleList implements Iterator
{
    private array $people = [];
    private int $position = 0;

    public function addPerson(Person $person): void
    {
        $this->people[] = $person;
    }

    // --- 5 методов интерфейса Iterator ---

    public function rewind(): void   // вернуть указатель в начало
    {
        $this->position = 0;
    }

    public function current(): mixed // текущий элемент
    {
        return $this->people[$this->position];
    }

    public function key(): int       // ключ текущего элемента
    {
        return $this->position;
    }

    public function next(): void     // сдвинуть указатель вперёд
    {
        ++$this->position;
    }

    public function valid(): bool    // есть ли элемент на текущей позиции
    {
        return isset($this->people[$this->position]);
    }
}

$list = new PeopleList();
$list->addPerson(new Person('Иван', 25, 'ivan_petrov'));
$list->addPerson(new Person('Мария', 30, 'maria_smith'));
$list->addPerson(new Person('Пётр', 41, 'petr_ivanov'));

foreach ($list as $key => $person) {
    echo $key . ': ' . $person . PHP_EOL; 
}
?>
