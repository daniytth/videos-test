<?php
$pageTitle = "2026-os Videós és VTuber Gála";
$cssFile = "Szavazas-2026.css";
include 'header.php';
?>



<div class="container">
    <h1 class="title">2026-os Videós és VTuber Gála</h1>
    <div class="divider"></div>

    <div class="form-group">
        <label for="name">Neved:</label><br>
        <input type="text" id="name" placeholder="Írd be a neved">
    </div>

    <div class="form-group">
        <label for="source">Honnét Hallottál Rólunk?</label><br>
        <input type="text" id="source" placeholder="Pl.: YouTube, barát, Discord">
    </div>

    <div class="next-button-container">
        <a href="Videósok.php" id="startLink" class="vote-button disabled">
            Tovább a Szavazásokhoz
        </a>
    </div>
</div>

<script>
const nameInput = document.getElementById("name");
const sourceInput = document.getElementById("source");
const startLink = document.getElementById("startLink");

function checkStartForm() {
    const nameFilled = nameInput.value.trim() !== "";
    const sourceFilled = sourceInput.value.trim() !== "";

    if (nameFilled && sourceFilled) {
        startLink.classList.remove("disabled");
    } else {
        startLink.classList.add("disabled");
    }
}
addEventListener("fetch", function ($event) {
    $event->respondWith(handleRequest($event->request));
});

function handleRequest($request) {
    return new Response("PHP Worker hello world", [
        "headers" => [ "content-type" => "text/plain" ]
    ]);
}
nameInput.addEventListener("input", checkStartForm);
sourceInput.addEventListener("input", checkStartForm);

startLink.addEventListener("click", function(e) {
    if (startLink.classList.contains("disabled")) {
        e.preventDefault();
    } else {
        localStorage.setItem("szavazo_nev", nameInput.value.trim());
        localStorage.setItem("szavazo_forras", sourceInput.value.trim());
    }
});
</script>

<?php include 'footer.php'; ?>
