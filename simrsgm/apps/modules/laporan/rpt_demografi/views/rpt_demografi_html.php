<table width="100%">
    <tr>
        <td style="text-align: center; font-weight: bold; font-size: 22px;">
            DATA DEMOGRAFI <?php echo strtoupper($post['jenis_nama']);?>
            <br>
            PASIEN RSIGM SULTAN AGUNG
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: bold; font-size: 16px;">
            <small>Periode : <?=$post['periode_awal']." s/d ".$post['periode_akhir']; ?></small>
        </td>
    </tr>
</table>
<hr>

<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: center; font-weight: bold; ">
            NAMA <?php echo strtoupper($post['jenis_nama']);?>
        </td>
        <?php
        foreach ($rpt[0] as $key => $value) {
            if($key!=="nama"){
                echo '<td style="text-align: center;width:120px; font-weight: bold; "> '. strtoupper(str_replace("_", " ", $key)).' </td>';
            }
        }
        ?>
    </tr>
    <?php
    foreach ($rpt as $key => $value) {
        echo '<tr>';
        foreach ($value as $sub_key => $sub_value) {
            if($sub_key==="nama"){
                echo '<td style="text-align: left; font-weight: bold; "> '. strtoupper($sub_value).' </td>';
            }else{
                echo '<td style="text-align: right; font-weight: bold; "> '. number_format($sub_value,0,',',".").' </td>';
            }
        }
        echo '</tr>';
    }
    ?>
</table>