<?php
include("includes/config.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<div style="margin-bottom: 100px;">
<?php include 'navigation.php'; ?></div>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
       
.navbar {
    padding: 0.5rem 1rem; 
    font-size: 0.875rem; 
}


.navbar .container {
    max-width: 93%; 
    padding: 0;
    border-radius: 5px;
}


.navbar-brand {
    font-size: 1.25rem; 
    padding: 0.5rem;
}


.nav-link {
    font-size: 0.875rem; 
    padding: 0.5rem 0.75rem; 
}

.dropdown-menu {
    font-size: 0.875rem; 
    padding: 0.5rem;
}

        body{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        form div {
            width:100%;
        }
        .product-card {
            display:flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }
        .product-card img {
            max-width: 100px;
            height: auto;
            margin-bottom: 10px;
        }
        .product-card  span{
            font-size: 14px;
        }
        .quantity-input {
            background-color: whitesmoke;
            width: 70px;
            margin-top: 10px;
        }
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .section-title {
            color: #6b8e23; /* Olive green color */
            padding:15px;
            border-bottom:3px solid #6b8e23;
            margin-bottom: 50px;
        }
        .quantity-input {
            width: 80px; /* Increased width */
            margin-top: 10px;
            text-align: center; /* Center align the number inside the input */
        }
        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 70%;
            margin:30px;
        }
        .form-container h2 {
            color: #0A2463;
            margin-bottom: 50px;
            font-size: 40px;
            font-weight:900;
            text-align: center;
        }
        form{
            width:100%;
            display: flex;
            align-items: center;
            flex-wrap:wrap;
            padding:10px;
        }
        .form-group {
            width: 50%;
            margin-bottom: 15px;
        }
        .form-group label,.remark-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group label {
            margin-left: 40px;
        }
        .form-group input, .form-group textarea {
            margin-left:40px;
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .remark-group{
            margin-left:40px;
            width: 70%;
            margin-bottom:15px;
        }
        .remark-group textarea {
            width:100%;
        }
        .form-group input[type="submit"]{
            width:200px;
            background-color: #0A2463;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #390099   ;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="section-title">HOUSEHOLD CONSUMABLES</h2>
        <form id="pledgeForm" action="donate_supplies1.php" method="post">
    
        
 <div class="row mb-5">
     <div class="col-md-3 product-card">
        <img src="donate_images/magchilli.jpg" alt="Chilli Sauce">
        <p>Chilli Sauce</p><span>[8000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item1-quantity" name="item1-quantity" value="0" min="0">
        <input type="hidden" id="item1-name" name="item1-name" value="Chilli Sauce">
        <input type="hidden" id="item1-price" name="item1-price" value="8000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/goatmilkshower.jpg" alt="Goat Milk Body Wash">
        <p>Goat Milk Body Wash</p><span>[12000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item2-quantity" name="item2-quantity" value="0" min="0">
        <input type="hidden" id="item2-name" name="item2-name" value="Goat Milk Body Wash">
        <input type="hidden" id="item2-price" name="item2-price" value="12000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/sesameoilbot.jpg" alt="Sesame Oil">
        <p>Sesame Oil (250ml)</p><span>[6000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item3-quantity" name="item3-quantity" value="0" min="0">
        <input type="hidden" id="item3-name" name="item3-name" value="Sesame Oil">
        <input type="hidden" id="item3-price" name="item3-price" value="6000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/digest.jpg" alt="Digestive Biscuits">
        <p>Digestive Biscuits</p><span>[5000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item4-quantity" name="item4-quantity" value="0" min="0">
        <input type="hidden" id="item4-name" name="item4-name" value="Digestive Biscuits">
        <input type="hidden" id="item4-price" name="item4-price" value="5000">
    </div>
</div>
<div class="row mb-5">
    <div class="col-md-3 product-card">
        <img src="donate_images/tenadl.jpg" alt="Adult Diapers Strap L Size">
        <p>Adult Diapers Strap L Size</p><span>[20000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item5-quantity" name="item5-quantity" value="0" min="0">
        <input type="hidden" id="item5-name" name="item5-name" value="Adult Diapers Strap L Size">
        <input type="hidden" id="item5-price" name="item5-price" value="20000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/tenadm.jpg" alt="Adult Diapers Strap M Size">
        <p>Adult Diapers Strap M Size</p><span>[15000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item6-quantity" name="item6-quantity" value="0" min="0">
        <input type="hidden" id="item6-name" name="item6-name" value="Adult Diapers Strap M Size">
        <input type="hidden" id="item6-price" name="item6-price" value="15000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/ensurelife.jpg" alt="Ensure Vanilla 850G">
        <p>Ensure Vanilla 850G</p><span>[80000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item7-quantity" name="item7-quantity" value="0" min="0">
        <input type="hidden" id="item7-name" name="item7-name" value="Ensure Vanilla 850G">
        <input type="hidden" id="item7-price" name="item7-price" value="80000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/ensureplus.jpg" alt="Ensure Plus 200ML">
        <p>Ensure Plus 200ML</p><span>[40000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item8-quantity" name="item8-quantity" value="0" min="0">
        <input type="hidden" id="item8-name" name="item8-name" value="Ensure Plus 200ML">
        <input type="hidden" id="item8-price" name="item8-price" value="40000">
    </div>
</div>
<div class="row mb-5">
    <div class="col-md-3 product-card">
        <img src="donate_images/glucernatriple.jpg" alt="Glucerna TripleCare Vanilla 400G">
        <p>Glucerna TripleCare Vanilla 400G</p><span>[40000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item9-quantity" name="item9-quantity" value="0" min="0">
        <input type="hidden" id="item9-name" name="item9-name" value="Glucerna TripleCare Vanilla 400G">
        <input type="hidden" id="item9-price" name="item9-price" value="40000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/cloroxb.jpg" alt="Clorox Bleach">
        <p>Clorox Bleach</p><span>[7000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item10-quantity" name="item10-quantity" value="0" min="0">
        <input type="hidden" id="item10-name" name="item10-name" value="Clorox Bleach">
        <input type="hidden" id="item10-price" name="item10-price" value="7000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/detergentuic.jpg" alt="Detergent Powder">
        <p>Detergent Powder</p><span>[11000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item11-quantity" name="item11-quantity" value="0" min="0">
        <input type="hidden" id="item11-name" name="item11-name" value="Detergent Powder">
        <input type="hidden" id="item11-price" name="item11-price" value="11000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/dishwashingl.jpg" alt="Dish Washing Liquid">
        <p>Dish Washing Liquid</p><span>[4000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item12-quantity" name="item12-quantity" value="0" min="0">
        <input type="hidden" id="item12-name" name="item12-name" value="Dish Washing Liquid">
        <input type="hidden" id="item12-price" name="item12-price" value="4000">
    </div>
</div>
<div class="row mb-5">
    <div class="col-md-3 product-card">
        <img src="donate_images/dettholmulti.jpg" alt="Dettol Cleaner">
        <p>Dettol Cleaner</p><span>[8000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item13-quantity" name="item13-quantity" value="0" min="0">
        <input type="hidden" id="item13-name" name="item13-name" value="Dettol Cleaner">
        <input type="hidden" id="item13-price" name="item13-price" value="8000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/cifcif.jpg" alt="CIF Cream">
        <p>CIF Cream</p><span>[11000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item14-quantity" name="item14-quantity" value="0" min="0">
        <input type="hidden" id="item14-name" name="item14-name" value="CIF Cream">
        <input type="hidden" id="item14-price" name="item14-price" value="11000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/toiletrolls.jpg" alt="Toilet Rolls">
        <p>Toilet Rolls</p><span>[2000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item15-quantity" name="item15-quantity" value="0" min="0">
        <input type="hidden" id="item15-name" name="item15-name" value="Toilet Rolls">
        <input type="hidden" id="item15-price" name="item15-price" value="2000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/tissuebox.jpg" alt="Tissue Boxes">
        <p>Tissue Boxes</p><span>[5000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item16-quantity" name="item16-quantity" value="0" min="0">
        <input type="hidden" id="item16-name" name="item16-name" value="Tissue Boxes">
        <input type="hidden" id="item16-price" name="item16-price" value="5000">
    </div>
</div>
<div class="row mb-5">
    <div class="col-md-3 product-card">
        <img src="donate_images/toothpaste.jpg" alt="Toothpaste">
        <p>Toothpaste</p><span>[3000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item17-quantity" name="item17-quantity" value="0" min="0">
        <input type="hidden" id="item17-name" name="item17-name" value="Toothpaste">
        <input type="hidden" id="item17-price" name="item17-price" value="3000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/magtomato.jpg" alt="Tomato Sauce">
        <p>Tomato Sauce</p><span>[10000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item18-quantity" name="item18-quantity" value="0" min="0">
        <input type="hidden" id="item18-name" name="item18-name" value="Tomato Sauce">
        <input type="hidden" id="item18-price" name="item18-price" value="10000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/nescafe.jpg" alt="3-in-1 Coffee">
        <p>3-in-1 Coffee</p><span>[30000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item19-quantity" name="item19-quantity" value="0" min="0">
        <input type="hidden" id="item19-name" name="item19-name" value="3-in-1 Coffee">
        <input type="hidden" id="item19-price" name="item19-price" value="30000">
     </div>
     <div class="col-md-3 product-card">
        <img src="donate_images/milo3in1.jpg" alt="3-in-1 Milo">
        <p>3-in-1 Milo</p><span>[25000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item20-quantity" name="item20-quantity" value="0" min="0">
        <input type="hidden" id="item20-name" name="item20-name" value="3-in-1 Milo">
        <input type="hidden" id="item20-price" name="item20-price" value="25000">
    </div>
</div>
<div class="row mb-5">
    <div class="col-md-3 product-card">
        <img src="donate_images/nestum.jpg" alt="3-in-1 Cereal">
        <p>3-in-1 Cereal</p><span>[31000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item21-quantity" name="item21-quantity" value="0" min="0">
        <input type="hidden" id="item21-name" name="item21-name" value="3-in-1 Cereal">
        <input type="hidden" id="item21-price" name="item21-price" value="31000">
    </div>
    <div class="col-md-3 product-card">
        <img src="donate_images/quaker.jpg" alt="Quaker Instant Oatmeal">
        <p>Quaker Instant Oatmeal</p><span>[20000 MMK]</span>
        <input type="number" class="form-control quantity-input" id="item22-quantity" name="item22-quantity" value="0" min="0">
        <input type="hidden" id="item22-name" name="item22-name" value="Quaker Instant Oatmeal">
        <input type="hidden" id="item22-price" name="item22-price" value="20000">
    </div>
  </div>
</div>
    <!-- Pledge Form -->
<div class="form-container">
    <h2>Pledge Details</h2>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="username" name="username" onkeydown="return /[a-zA-Z ]/i.test(event.key)" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9]+" maxlength="11" minlength="7" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="remark-group">
                <label for="remark">Remark:</label>
                <textarea id="remark" name="remark" rows="4"></textarea>
            </div>
            <div class="form-group">
                <input type="submit" value="Submit">
                <a href="donate.php" class="btn btn-secondary">Back</a>
            </div>
            
        </form>
</div>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.getElementById('pledgeForm').addEventListener('submit', function() {
            var items = [];
            var productCards = document.querySelectorAll('.product-card');
            
            productCards.forEach(function(card, index) {
                var quantityInput = card.querySelector('input[type="number"]');
                var name = card.querySelector('input[type="hidden"][id$="-name"]').value;
                var price = card.querySelector('input[type="hidden"][id$="-price"]').value;
                var quantity = quantityInput.value;
                
                if (quantity > 0) {
                    items.push({
                        name: name,
                        price: price,
                        quantity: quantity
                    });
                }
            });
            console.log('Form Data:', Array.from(formData.entries()));

            document.getElementById('all-items').value = JSON.stringify(items);
        });

    </script>
    <!-- Footer Section -->
    <div class="footer-container" style="width: 100%; margin-top: 100px;">
        <footer style="background-color: rgba(255, 255, 255, 0.4); color: black; padding: 20px 0; font-family: 'Times New Roman'; box-shadow: 4px -4px 8px rgba(0, 0, 0, 0.2);">
            <div class="container" style="max-width: 100%; margin: 0 auto;">
                <div class="row" style="display: flex; justify-content: space-between;">
                    <!-- Address Section -->
                    <div class="col-md-4" style="margin-left: 150px;">
                        <h5>Contact Us</h5>
                        <p><i class="fa-solid fa-location-dot"></i> 1234 Main Street, Anytown, Myanmar</p>
                        <p><i class="fa-solid fa-phone"></i> Phone: +95 987654321</p>
                        <p><i class="fa-regular fa-envelope"></i> Email: goldenyear@gmail.com</p>
                    </div>

                    <!-- Social Media Icons -->
                    <div class="col-md-4">
                        <h5>Follow Us</h5>
                        <a href="https://facebook.com" target="_blank" style="color: black; text-decoration: none; margin-right: 10px; font-size: 40px;">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" style="color: black; text-decoration: none; margin-right: 10px; font-size: 40px;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" style="color: black; text-decoration: none; font-size: 40px;">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>

                    <!-- Copyright Section -->
                    <div class="col-md-12 text-center" style="color: black; margin-top: 20px;">
                        <small>Copyright &copy; 2023 Golden Age Home</small>
                    </div>
                </div>
            </div>
        </footer>
    </div>


</body>
</html>

