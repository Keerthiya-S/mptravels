<?php
include 'db_connect.php';

// Fetch latest popup data
$res = mysqli_query($conn, "SELECT * FROM packages_popup ORDER BY id DESC LIMIT 1");

if (mysqli_num_rows($res) == 0) {
    return; // no popup uploaded
}

$data = mysqli_fetch_assoc($res);
$image = "uploads/" . $data['image'];
$desc = $data['description'];
?>

<!-- Popup Container -->
<style>
    #packagePopup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 999999;
    }

    #packagePopup .popup-box {
        background: #fff;
        width: 90%;
        max-width: 450px;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        animation: fadeIn 0.4s ease;
    }

    #packagePopup img {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    #popup-close {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 22px;
        cursor: pointer;
        color: #fff;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: scale(0.8);}
        to {opacity: 1; transform: scale(1);}
    }
</style>

<div id="packagePopup">
    <div id="popup-close">&times;</div>

    <div class="popup-box">
        <img src="<?php echo $image; ?>" alt="Package">
        <p><?php echo $desc; ?></p>

        <a href="popupbooking.php" class="btn btn-danger px-4 mt-2">Book Now</a>
    </div>
</div>

<script>
    // Show popup every 30 seconds
    function showPopup() {
        document.getElementById("packagePopup").style.display = "flex";
    }

    // Auto show popup after 5 seconds
    setTimeout(showPopup, 5000);

    // Show again every 60 seconds
    setInterval(showPopup, 60000);

    // Close popup
    document.getElementById("popup-close").onclick = function () {
        document.getElementById("packagePopup").style.display = "none";
    };
</script>
