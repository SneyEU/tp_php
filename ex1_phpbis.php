<?php

$user =("Taper Mr, Mme ou Mlle : ");
echo('vardump( $user): ');

switch ($user) {
    case "Mr":
        echo "Monsieur";
        break;
    case "Mme":
        echo "Madame";
        break;
    case "Mlle":
        echo "Mademoiselle";
        break;
    default:
        echo "Autre";
        break;
}
?>