<?php
class AgeException extends Exception
{
    public function construct($age)
    {
        parent::construct("Uživatel je příliš mladý. Věk: $age");
    }
}
function registerUser($age)
{
    if ($age < 18) {
        // Vyhození vlastní výjimky
        throw new AgeException($age);
    }

    return "Registrace proběhla úspěšně.";
}
try {
    echo registerUser(16);
} catch (AgeException $e) {
    echo "Chyba registrace: " . $e->getMessage();
}

?>