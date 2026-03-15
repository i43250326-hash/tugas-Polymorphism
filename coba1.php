<?php
#Contoh Implementasi Interface
interface Pembayaran {

public function prosesPembayaran();

}

#Contoh  Implementasi Class
Class TransferBank Implements Pembayaran{

    public function prosesPembayaran() {
        echo " Pembayaran Melalui  Transfer Bank";
    }

}

class Ewallet implements pembayaran {

public function prosesPembayaran() {
    echo "Pembayaran melalui E-wallet";
}

}

class KartuKredit implements Pembayaran {

public function prosesPembayaran() {
    echo "Pembayaran melalui Kartu Kredit";
    }

}

#contoh Pemanggilan
$p1 = new TransferBank();
$p2 = new EWallet();
$p3 = new KartuKredit();

$p1->prosesPembayaran();
echo "<br>";

$p2->prosesPembayaran();
echo "<br>";

$p3->prosesPembayaran();
?>
