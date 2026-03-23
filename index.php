<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Przesłanie formularza do bazy danych</h1>

    <?php 
    // powyżej znacznik otwierający ten blok php 

    // to jest przykład komentarza - nie wykonuje się podczas uruchamiania kodu


    // ===============
    // !!! Każda instrukcja kończy się średnikiem
    // ===============


    // deklarowanie zmiennych
    // dla dłuższych nazw zmiennych używamy camelCase jak w javasript
    $dlugaNazwaZmiennej = "używamy camelCase jak w javasript";
    $color = "red";
    // wielkość liter ma znaczenie przy nazwach zmiennych
    // $color i $Color to dwie różne zmienne
    $Color = "blue";

    // Typy zmiennych

    // zmienne łańcuchowe - string
    $imie="Jan";
    $nazwisko="Kowalski";

    // wyświetlanie - echo oraz łączenie tekstu, znaczników oraz zmiennych przy użyciu cudzysłowu
    // zmienne są iterpolowwane, czyli zamieniamy je na odpowiednie wartości
    echo "<h2>Kolor tej strony to $Color, $color</h2>";
    // jeżeli użyjemy apostrofu to tekst jest traktowany dosłownie, bez interpolacji
    echo '<h2>kolor tej strony to $Color, $color</h2>';
    // możemy też wyświetlić to jako zmienną
    $komunikat = "<h2>kolor tej strony to $Color, $color</h2>";
    echo $komunikat;
    // w przypadku bardziej złożonego html bez zmiennych wygodniej jest używać apostrofu zamiast cudzysłowu
    echo '<div class="kontener">Tekst w apostrofie</div>';
    // poniżej musimy escapować cudzysłowy wewnątrz, żeby php nie myślał, ze to koniec ciągu
    echo "<div class=\"kontener\">Tekst w cudzysłowie</div>";

    // zmienne numeryczne
    // Liczby całkowite - int
    $wiek = 17;
    // Liczby zmiennoprzecinkowe - float
    $pi = 3.14;
    // zmienna logiczna - bool
    $czyPelnoletni = false;
    /* 
    
    przykład komentarza wieloliniowego

    var_dump() to jedna z najważniejszych funkcji diagnostycznych w PHP. 
    Służy ona do wyświetlania szczegółowych informacji o zmiennej, 
    co jest nieocenione podczas debugowania (szukania błędów) w kodzie.
    W przeciwieństwie do echo, które wypisuje tylko samą treść, 
    var_dump pokazuje "bebechy" zmiennej: jej typ, długość oraz strukturę. 
    
    */
    var_dump($pi);
    echo "Nazywam się: $imie $nazwisko i mam $wiek lat <br>";
    // możemy też użyć kropki do łączenia łancuchów
    // należy pamiętać o spacjach aby oddzielać
    echo "Łaczę kropkami: ".$imie." ".$nazwisko." i mam ".$wiek." lat <br>";

    // konstrukcja warunkowa if-else
    if($czyPelnoletni ){
        echo "Jestem pełnoletni<br>";
    } else {
        echo "Jestem niepełnoletni<br>";
    }
    echo '<hr>';

   /*  Tablice
    Tablica indeksowana
    zalecana składnia - podobnie jak w js */
     $owoce = ["banan", "kiwi", "arbuz"];
    // starsza składnia 
    $owoceStarsze = array("banan", "kiwi", "arbuz");

    // wyswietlenie zawartości indeksu 1
    echo $owoce[1]."<br>";
    // nadanie nowej wartości indeksu 1
    $owoce[1] = "mango";
    echo $owoce[1]."<br>";
    echo var_dump($owoce)."<br>";
    echo $imie."<br>".$nazwisko."<br>".$wiek."<br>";
    // echo "<br>";
    var_dump($owoce)."<br>";
    echo '<hr>';


    echo "<br>Pętla: <br>";
    /* petla foreach - iteruje dla każdego elementu w danym zbiorze
    $owoce to zbiór elementu, który mamy w tablicy
    $owoc to zmienna wewnętrzna pętli, oznaczajaca pojedyńczy element zbioru
    konwencja jest taka, że uzwamy liczby pojedyńczej nazwy zbioru
    np.: owoce - owoc, ksiązki - ksiażka,  elementy - element itp..
    nazwa tej zmiennej oczywiście może być dowolna ale tak piszemy bardziej zrozumiały kod */
    foreach($owoce as $owoc){
        echo $owoc."<br>";
    }

    // znacznik kończący ten blok php
    ?>
    
    <hr>

    <?php 
    // nowy blok kodu php
    // tworzymy zmienne, które wykorzystamy do połączenia z bazą mysql
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "klienci";
    // utworzenie połaczenia z bazą
    $conn = mysqli_connect($host, $user, $pass, $dbname);
    // sprawdzamy czy połaczenie z bazą działa, jeśli nie zwracamy błąd
    if(!$conn){
        die("Błąd połączenia: ".mysqli_connect_error());
    }
    /* 

    Następnie, jeśli mamy działające połączenie, sprawdzamy, czy istnieje zmienna $_POST.
    $_POST to jedna z najważniejszych superglobalnych tablic w PHP.
    Służy ona do odbierania danych przesłanych z formularza HTML za pomocą metody HTTP POST.
    Mówiąc prościej: gdy użytkownik wpisuje coś w formularzu na stronie i klika "Wyślij",
    PHP pakuje te dane do "pudełka" o nazwie $_POST, do którego masz dostęp w swoim kodzie.
    Poniżej, w formularzu mamy:
    <button type="submit" name="dodaj">Dodaj do bazy</button>

    Atrybut name="dodaj"

    odpowiada za to, jak identyfikowany jest w tablicy $_POST, czyli jaką nazwę przekazujemy do zmiennej $_POST
    tak jak poniżej
    
    $_POST['dodaj']

    Słowo "superglobalna" oznacza, że zmienna $_POST jest dostępna wszędzie w Twoim skrypcie – 
    wewnątrz funkcji, klas czy oddzielnych plików – bez konieczności używania słowa kluczowego global
    */
    if(isset($_POST['dodaj'])){
        // pobieranie danych z formularza
        $imie = $_POST['imie'];
        $nazwisko = $_POST['nazwisko'];
        $wiek = $_POST['wiek'];
        /* sprawdzamy czy połaczenie istnieje na tym etapie, 
        wcześniej sprawdzaliśmy czy jest jakiś problem z połączeniem z bazą
        poprzez negację !conn */
        if($conn){
            /* 
            tworzymy zmienną z zapytaniem SQL, aby ułatwić sobie skorzystanie z tego zapytania później
            jako wartości używamy $imie, itd. które pobraliśmy z $_POST['imie']
            dla ułatwienia nazwalismy zmienne tak jak kolumny w tabeli bazy danych
            ale nie jest to konieczne, a czasami nawet niewskazane 
            */
            $sql = "INSERT INTO klienci(imie, nazwisko, wiek) VALUES('$imie', '$nazwisko', $wiek)";
            /* sprawdzamy czy nasze połaczenie się powiodło
            mysqli_query przyjmuje 2 parametry - połaczenie z bazą i zapytanie sql
            jeśli wszytsko jest ok, to dane z formularza zostaną dodane do bazy,
            jeśli nie to dostaniemy komunikat o błędzie */
            if(mysqli_query($conn, $sql)){
                echo "<p>Dodano pomyślnie do bazy</p> ";
            }else {
                echo "<p>Błąd:</p> ". mysqli_error();
            }
        // zamykamy połaczenie z bazą
        mysqli_close($conn);
        }
    }

    // koniec bloku php
    ?>

    <!-- Formularz z którego wysyłamy dane, powinien być za blokiem php, 
         jeśli jest w tym sammym dokumencie php,
         który odpowiada za przesłanie danych do bazy -->
    <h2>Formularz</h2>
    <!-- metoda POST - umozliwia przesłanie danych -->
    <form action="" method="POST">
        <!-- zwracamy uwagę, aby w każdym przesyłanym polu był atrybut name -->
         <label for="imie">
             Imię: <input type="text" name="imie" id="imie">
         </label>
        <label for="nazwisko">
            Nazwisko: <input type="text" name="nazwisko" id="nazwisko">
        </label>
        <label for="wiek">
            Wiek: <input type="number" name="wiek" id="wiek">
        </label>
        <!-- atrybut name z buttona typu submit będzie wykorzystany przez PHP do rozpoznania formularza -->
        <button type="submit" name="dodaj">Dodaj do bazy</button>
    </form>
</body>
</html>