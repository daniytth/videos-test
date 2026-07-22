<?php
$pageTitle = "Videós Díjátadó 2026";
$cssFile = "Videósok.css";
include 'header.php';
?>

<h1 class="title">Videós Díjátadó 2026</h1>

<div class="subcategories-grid">
    <?php
    $categories = [
        "videos-1" => "Legvicessebb tartalomgyártó",
        "videos-2" => "Legkomolyabb tartalomgyártó",
        "videos-3" => "Legkreatívabb tartalomgyártó",
        "videos-4" => "Legoktatóbb tartalomgyártó",
        "videos-5" => "Legjobb közösségi interakció tartalomgyártó",
        "videos-6" => "Legjobban fejlödő tartalomgyártó",
        "videos-7" => "Legjobb Minecraftos tartalomgyártó"
    ];

    foreach ($categories as $id => $name): ?>
        <div class="subcategory">
            <strong><?php echo $name; ?></strong>
            <label><input type="radio" name="<?php echo $id; ?>">Rolcsial</label>
            <label><input type="radio" name="<?php echo $id; ?>">Zoli2D</label>
            <label><input type="radio" name="<?php echo $id; ?>">Osperyx</label>
            <label><input type="radio" name="<?php echo $id; ?>">Csuszka</label>
        </div>
    <?php endforeach; ?>
</div>

<div class="next-button-container">
    <a href="Minecraft.php" id="nextLink" class="vote-button disabled">Következő</a>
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

            localStorage.setItem("video_" + kategoriaNeve, label.innerText.trim());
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
