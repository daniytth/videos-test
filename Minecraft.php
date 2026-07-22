<?php 
$pageTitle = "Minecraftos Díjátadó 2026";
$cssFile = "Minecraft.css";
include 'header.php'; 
?>

<h1 class="title">Minecraftos Díjátadó 2026</h1>

<div class="subcategories-grid">
    <?php
    $categories = [
        "mc-1" => "Legjobb pvp-s",
        "mc-2" => "Legjobb taktikai megoldó Minecraft-os",
        "mc-3" => "Legjobb hardcore sorozat",
        "mc-4" => "Legjobb smp Minecraft-os",
        "mc-5" => "Legviccesebb Minecraft-os"
    ];

    foreach ($categories as $id => $name): ?>
        <div class="subcategory">
            <strong><?php echo $name; ?></strong>
            <label><input type="radio" name="<?php echo $id; ?>">A</label>
            <label><input type="radio" name="<?php echo $id; ?>">B</label>
        </div>
    <?php endforeach; ?>
</div>

<div class="next-button-container">
    <a href="VTuberek.php" id="nextLink" class="vote-button disabled">Következő</a>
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
            
            localStorage.setItem("mc_" + kategoriaNeve, label.innerText.trim());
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