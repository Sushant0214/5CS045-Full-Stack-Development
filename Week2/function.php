
    <?php
          function formatPrice($pp){
        echo "Rs {$pp}";
    }

    function  getProductsUnderPrice($products3, $max){
        return array_filter($products3, fn($a)=>$a['price']<=$max);
 }
    ?>
