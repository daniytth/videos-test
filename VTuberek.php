<?php
$pageTitle = "Vtuberes Díjátadó 2026";
$cssFile = "VTuberek.css";
include 'header.php';
?>

<h1 class="title">Vtuberes Díjátadó 2026</h1>

<div class="subcategories-grid">
    <div class="subcategory">
        <strong>Legjobb VTuber Karakter (Személy)</strong>
        <label><input type="radio" name="vtuber-char">Sylendra</label>
        <label><input type="radio" name="vtuber-char">Ely</label>
        <label><input type="radio" name="vtuber-char">(NanaAri)</label>
        <label><input type="radio" name="vtuber-char">KitEris</label>
        <label><input type="radio" name="vtuber-char">Velianna</label>
    </div>

    <div class="subcategory">
        <strong>Legjobb VTuber Modell</strong>
        <label><input type="radio" name="vtuber-model">Ely</label>
        <label><input type="radio" name="vtuber-model">Velianna</label>
        <label><input type="radio" name="vtuber-model">Sylendra</label>
        <label><input type="radio" name="vtuber-model">KitEris</label>
        <label><input type="radio" name="vtuber-model">(NanaAri)</label>
    </div>

    <div class="subcategory">
        <strong>Legjobb VTuber Csapat</strong>
        <label><input type="radio" name="vtuber-team">V-Café (Sylendra, Ely és NanaAri)</label>
        <label><input type="radio" name="vtuber-team">KitEris és Velianna</label>
        <label><input type="radio" name="vtuber-team">(Számszeríjász és KitEris)</label>
    </div>

    <div class="subcategory">
        <strong>Legjobb Szórakoztató VTuber</strong>
        <label><input type="radio" name="vtuber-fun">Sylendra</label>
        <label><input type="radio" name="vtuber-fun">Velianna</label>
        <label><input type="radio" name="vtuber-fun">(NanaAri)</label>
        <label><input type="radio" name="vtuber-fun">KitEris</label>
        <label><input type="radio" name="vtuber-fun">Ely</label>
    </div>

    <div class="subcategory">
        <strong>Legstabilabb VTuber Stream</strong>
        <label><input type="radio" name="vtuber-stable">Sylendra</label>
        <label><input type="radio" name="vtuber-stable">Ely</label>
        <label><input type="radio" name="vtuber-stable">(NanaAri)</label>
        <label><input type="radio" name="vtuber-stable">KitEris</label>
        <label><input type="radio" name="vtuber-stable">Velianna</label>
    </div>

    <div class="subcategory">
        <strong>Legjobb Közösségi Interakció VTuber</strong>
        <label><input type="radio" name="vtuber-inter">KitEris</label>
        <label><input type="radio" name="vtuber-inter">(NanaAri)</label>
        <label><input type="radio" name="vtuber-inter">Velianna</label>
        <label><input type="radio" name="vtuber-inter">Sylendra</label>
        <label><input type="radio" name="vtuber-inter">Ely</label>
    </div>

    <div class="subcategory">
        <strong>Legjobban Fejlödő VTuber</strong>
        <label><input type="radio" name="vtuber-dev">Ely</label>
        <label><input type="radio" name="vtuber-dev">KitEris</label>
        <label><input type="radio" name="vtuber-dev">(NanaAri)</label>
        <label><input type="radio" name="vtuber-dev">Velianna</label>
        <label><input type="radio" name="vtuber-dev">Sylendra</label>
    </div>

    <div class="subcategory">
        <strong>Legjobb Technikai Megoldó VTuber</strong>
        <label><input type="radio" name="vtuber-tech">Hexa (NanaAri)</label>
        <label><input type="radio" name="vtuber-tech">KitEris</label>
        <label><input type="radio" name="vtuber-tech">Sylendra</label>
        <label><input type="radio" name="vtuber-tech">Velianna</label>
        <label><input type="radio" name="vtuber-tech">Ely</label>
    </div>
</div>

<div class="next-button-container">
    <a href="bekuldes.php" id="nextLink" class="vote-button disabled">Beküldés</a>
</div>

<script>
const nextLink = document.getElementById("nextLink");
const categories = document.querySelectorAll(".subcategory");

categories.forEach(category => {
    const labels = category.querySelectorAll("label");
    const kategoriaNeve = category.querySelector("strong").innerText.trim();

    labels.forEach(label => {
        label.addEventListener("click", () => {
            labels.forEach(l => l.classList.remove("selected"));
            label.classList.add("selected");

            localStorage.setItem("vtuber_" + kategoriaNeve, label.innerText.trim());
            checkAllSelected();
        });
    });
});

function checkAllSelected() {
    let allSelected = true;
    categories.forEach(category => {
        if (!category.querySelector("label.selected")) {
            allSelected = false;
        }
    });
    if (allSelected) {
        nextLink.classList.remove("disabled");
    } else {
        nextLink.classList.add("disabled");
    }
}
</script>

<?php include 'footer.php'; ?>
