<?php
$conn = mysqli_connect("localhost", "root", "", "filtergana");

if (mb_strlen($kanji) == 0 ||
    mb_strlen($furigana) == 0) {
    die("Error: Invalid request."); # prevent someone from submitting empty entries
}

# Doing this prevents weird html characters from being inputed into our database as gibberish
# Gibberish is better than threatening html characters
# More secure against XSS and HTML injections
$kanji = strip_tags(trim($_POST["kanji"]));
$okurigana = strip_tags(trim($_POST["okurigana"]));
$furigana = strip_tags(trim($_POST["furigana"]));
$meaning = strip_tags(trim($_POST["meaning"]));

# Doesn't let inputs exceed these given lengths
if (mb_strlen($kanji) > 10 ||
    mb_strlen($okurigana) > 5 ||
    mb_strlen($furigana) > 15 ||
    mb_strlen($meaning) > 75) {
        echo "<script>
            alert('Input too long.');
            window.location.href='form.php';
            </script>";
        exit;
}

# Anti-SQL Injection Build
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO filtered_words (kanji, okurigana, furigana, meaning)
     VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $kanji,
    $okurigana,
    $furigana,
    $meaning
);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: wordlist.php");
exit;
?>