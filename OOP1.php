<?php

class Company{

    public $name;
    public $location;
    public $tot_employees = 0; 
    public static $avg_salary = 1500;
    public static $total = 0;

    public function __construct($nome, $sede, $dipendenti = 0){
        $this->name = $nome;
        $this->location = $sede;
        $this->tot_employees = $dipendenti;
    }

    public function printCheckEmployees(){
        if($this->tot_employees > 0){
            echo "L'ufficio $this->name con sede in $this->location ha ben $this->tot_employees dipendenti.\n";
        }else{
            echo "L'ufficio $this->name con sede in $this->location non ha dipendenti.\n";
        }
    }

    public function calculateAnnualCost($months = 12){
        return $this->tot_employees * (self::$avg_salary * $months);
    }

    public function printCalculatedAnnualCost($months = 12){
        echo "----- $this->name -----\n";
        echo "Il costo annuale dell'ufficio $this->name è di " .$this->calculateAnnualCost($months) . " euro\n";
    }

    public function calculateProgressiveCost($months = 12){
        return self::$total += $this->calculateAnnualCost($months);
    }

    public static function printCalculatedFinalTotal(){
        echo "La holding ha una previsione di spesa pari a: " .self::$total . " euro\n";
    }
}

// Creo 5 aziende
$company1 = new Company('Aulab' ,'Italia' , 50);
$company2 = new Company('Nintendo', 'Giappone', 5);
$company3 = new Company('Google', 'USA', 1000);
$company4 = new Company('Ferrari', 'Italia', 200);
$company5 = new Company('Sony', 'Giappone', 300);

// Stampo informazioni sui dipendenti
$company1->printCheckEmployees();
$company2->printCheckEmployees();
$company3->printCheckEmployees();
$company4->printCheckEmployees();
$company5->printCheckEmployees();

echo "\n";

// Calcolo e stampo costi annuali
$company1->printCalculatedAnnualCost();
$company2->printCalculatedAnnualCost();
$company3->printCalculatedAnnualCost();
$company4->printCalculatedAnnualCost();
$company5->printCalculatedAnnualCost();

echo "\n";

// Calcolo totale cumulativo di tutte le aziende
$company1->calculateProgressiveCost();
$company2->calculateProgressiveCost();
$company3->calculateProgressiveCost();
$company4->calculateProgressiveCost();
$company5->calculateProgressiveCost();

//  Stampo il totale finale
Company::printCalculatedFinalTotal();