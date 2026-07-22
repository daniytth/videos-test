<?php 
$pageTitle = "2026-os Videós és VTuber Gála - Köszönjük!";
$cssFile = "bekuldes.css";
include 'header.php'; // Ha a közös fejlécet használod, ha nem, hagyd meg a sima HTML szerkezetet
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2026-os Videós és VTuber Gála</title>
    <link rel="stylesheet" href="bekuldes.css">
</head>
<body>
    <div class="center-title">
        <h1 class="title">Köszönjük, hogy szavaztál!</h1>
        <h2>Élőadás:
            <a href="https://www.youtube.com/@Gamer.zongorista/streams" class="vote-button" target="_blank">MixBeat</a>
        </h2>
    </div>

    <div class="countdown">
        <h1>Visszaszámlálás indulásig</h1>
        <div id="timer">Betöltés...</div>
    </div>

<script src="script.js"></script>
<script>
// CÉL DÁTUM (év, hónap-1, nap, óra, perc, mp)
const targetDate = new Date(2026, 6, 15, 20, 15, 0);

// vezető nullák
const pad = n => String(n).padStart(2, "0");

function updateCountdown() {
    const now = new Date();
    const diff = targetDate - now;

    if (diff <= 0) {
        document.getElementById("timer").innerHTML = "🎉 ELINDULT!";
        return;
    }

    const month = Math.floor(diff / (1000 * 60 * 60 * 24 * 30));
    const days = Math.floor((diff % (1000 * 60 * 60 * 24 * 30)) / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((diff / (1000 * 60)) % 60);
    const seconds = Math.floor((diff / 1000) % 60);

    document.getElementById("timer").innerHTML =
        `${month} hónap ${days} nap ${pad(hours)} óra ${pad(minutes)} perc ${pad(seconds)} mp`;
}

updateCountdown();
setInterval(updateCountdown, 1000);

// --- AUTOMATIKUS BEKÜLDÉS A CPANEL REISZTERBE ---
window.addEventListener("DOMContentLoaded", async () => {
    const szavazasAdat = {
        name: localStorage.getItem("szavazo_nev") || "Névtelen",
        source: localStorage.getItem("szavazo_forras") || "Ismeretlen",
        votes_data: {}
    };

    // Összegyűjtjük a kategóriákat a memóriából
    for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        if (key.startsWith("video_") || key.startsWith("mc_") || key.startsWith("vtuber_")) {
            szavazasAdat.votes_data[key] = localStorage.getItem(key);
        }
    }

    // Csak akkor küldünk, ha van is benne adat
    if (Object.keys(szavazasAdat.votes_data).length > 0) {
        try {
            // Elküldjük a mento.php fájlnak a HELYES változót (szavazasAdat)
            const response = await fetch("mento.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(szavazasAdat)
            });

            if (response.ok) {
                console.log("Szavazat elmentve a cPanel adatbázisba!");
                localStorage.clear(); // Memória kiürítése a következő szavazónak
            } else {
                console.error("Hiba történt a mentés során.");
            }
        } catch (err) {
            console.error("Hálózati hiba történt:", err);
        }
    }
});
</script>
</body>
</html>