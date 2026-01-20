
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelulusan</title>
</head>
<body
style="
        background-image: url(bg.jpg);
        width: 100%;
        height: 100vh;
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        color: #ffffff;
">
<?php
    $BIG=$_POST['big'];
    $BI=$_POST['bin'];
    $MTK=$_POST['mat'];
    $IPAS=$_POST['ipas'];
    $PPLG=$_POST['pplg'];
    $NAM=$_POST['nm'];
    $NIS=$_POST['ns'];

    $kkm_big=73;
    $kkm_bin=73;
    $kkm_mm=70;
    $kkm_ipa=75;
    $kkm_pplg=75;

    $total=$BIG+$BI+$MTK+$IPAS+$PPLG;
    $rata=$total/5;

    $lulus=true;
    
    if($BIG < $kkm_big){
        $lulus=false;
        
    }
    if($BI < $kkm_bin){
        $lulus=false;
        
    }
    if($MTK < $kkm_mm){
        $lulus=false;
        
    }
    if($IPAS < $kkm_ipa){
        $lulus=false;
        
    }
    if($PPLG < $kkm_pplg){
        $lulus=false;
        
    }
$alasan=[];
    if($rata>=75 && $lulus){
        $lulu="LULUS👏";
        $keterangan = "Semua syarat kelulusan terpenuhi";

    }
    else{
        $lulu="TIDAK LULUS😫";
if ($rata <75) {
    $alasan[]= "Nilai rata-rata kurang dari KKM";
}

if (!$lulus) {
    $alasan[]= "Terdapat nilai di bawah KKM";
}
        $keterangan = "TIDAK LULUS karena:<br>•"
        .implode("<br>•",$alasan);

    }
?>

<center>
    <form action="proses.php" method="post">
        <table border="1" style="
        border-color: rgb(0, 68, 255);
            border-radius: 15px;
            border: 2px solid #00d4ff;
            box-shadow: 0 8px 9px rgba(0, 212, 255, 0.5);
            background-color:rgba(18, 18, 18, 0.516);
            text-shadow: 0px 2px 4px rgba(3, 79, 243, 0.964);"cellspacing="10px">
            <tr >
                <th colspan="2" style="padding: 15px;background-image:url(bg.jpg);border-radius: 10px;background-size: cover; background-position: center;padding: 20px; background-repeat: no-repeat;">HASIL KELULUSAN
                </th>
            </tr>
            <tr>
                <th align="left">NAMA</th>
                <td><?php echo $NAM?></td>
            </tr>
            <tr>
                <th align="left">NISN</th>
                <td><?php echo $NIS?></td>
            </tr>
            <tr>
                <th align="left">B.INDO</th>
                <td><?php echo $BI?></td>
            </tr>
            <tr>
                <th align="left">B.ING</th>
                <td><?php echo $BIG?></td>
            </tr>
            <tr>
                <th align="left">MATH</th>
                <td><?php echo $MTK?></td>
            </tr>
            <tr>
                <th align="left">IPAS</th>
                <td><?php echo $IPAS?></td>
            </tr>
            <tr>
                <th align="left">PPLG</th>
                <td><?php echo $PPLG?></td>
</tr>
            <tr>
                <th align= "center" colspan="2">STATUS :<?php echo $lulu?></th>
            </tr>
            <tr>
                <th align= "center" colspan="2">RATA-RATA : <?php echo $rata ?></th>
                <tr>
  <th colspan="2" align="center">
    ALASAN : <br><?php echo $keterangan; ?>
  </th>
</tr>

        </table>

    </form>
    </center>
</body>
</html>