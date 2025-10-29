<?php

$user =("Taper Mr, Mme ou Mlle : ");
echo('vardump( $user): ');

if ($user == "Mr") {
    echo "Monsieur";
} elseif ($user == "Mme") {
    echo "Madame";
} elseif ($user == "Mlle") {
    echo "Mademoiselle";
} else {
    echo "Autre";
}
?>