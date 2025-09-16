<?php
$person = htmlspecialchars($_POST['person'],ENT_QUOTES);
$order_type = htmlspecialchars($_POST['order_type'],ENT_QUOTES);
$order_count = htmlspecialchars($_POST['order_count'],ENT_QUOTES);

print "私は". $person. "<br />";
print "ご希望の商品は". $order_type. "<br />";
print "注文数は". $order_count;