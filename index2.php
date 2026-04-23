<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $samochod =["marka" => "Fiat", 
                "model" => "126p", 
                "kolor" => "czerwony"
                ];
    echo $samochod["marka"]."<br>";
    $samochod["marka"] = "Opel";
    echo $samochod["marka"]."<br>";

    $samochod["przebieg"] = 170000;
    echo $samochod["przebieg"]."<br>";

    $samochody = [["marka" => "Fiat", 
                "model" => "126p", 
                "kolor" => "czerwony"
            ],
                ["marka" => "Opel", 
                "model" => "Corsa", 
                "kolor" => "niebieski"
                ]
            ];
    echo $samochody[0]["marka"]."<br>";
    
    $samochody_asocjacyjna = ["samA"=> ["marka" => "Fiat", 
                "model" => "126p", 
                "kolor" => "czerwony"
            ],
               "samB"=>  ["marka" => "Opel", 
                "model" => "Corsa", 
                "kolor" => "niebieski"
                ]
            ];

       echo $samochody_asocjacyjna["samA"]["marka"]."<br>";
       foreach($samochody as $klucz => $wartosc )  {
        echo "To jest klucz: $klucz, a to wartość: $wartosc <br>";
        foreach($wartosc as $samKlucz => $samWartosc) {
            echo "To jest klucz: $samKlucz, a to wartość: $samWartosc <br>";
        }
       }   
        $host = "localhost";
        $user = "root";
        $pass = "";
        $dbname = "klienci";

        $conn = mysqli_connect($host, $user, $pass, $dbname);
        if(!$conn){
            die("Błąd połączenia".mysqli_connect_error());
        }

        $sql="SELECT * FROM klienci";
        $wynik = mysqli_query($conn, $sql);
        while ($wiersz = mysqli_fetch_row($wynik)){
            echo "$wiersz[0] $wiersz[1] <br>";
        }
        while ($wiersz = mysqli_fetch_assoc($wynik)){
            echo '$wiersz["imie"] $wiersz["nazwisko"] <br>';
        }


    
    ?>

    

</body>
</html>