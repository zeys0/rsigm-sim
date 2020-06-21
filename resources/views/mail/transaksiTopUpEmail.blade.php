<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>

<page backbottom="7mm" backtop="45mm">
    <!-- <page_header >
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 80px; ">
                    <img src="{{ asset('assets/img/logo.png') }}" style="width: 80px; margin-bottom: 10px;">
                </td>
                <td style="width: 630px;"> 
                    <table>
                        <tr>
                            <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 630px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 630px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
                        </tr>
                    </table>
                </td>
            </tr> 
        </table>
        <hr/>
    </page_header> -->

    <page_footer>
        <div style="text-align:center;">
            <table cellpadding="0" cellspacing="0" style="margin-top:30px;">
                <tr>
                    <td>
                        <div style="padding: 0px 40px;">
                            <div>Dear {{ $mail['user']->name }},</div>
                            <div style="margin-top:20px;">Terimakasih telah melakukan pengisian saldo, untuk saat ini saldo anda Rp. {{ number_format( $mail['user']->deposit + $mail['logDeposit']->deposit_in) }}.</div>
                            <div style="margin-top:40px;"> Terima Kasih,</div>
                            <div>SIM RSIGM Sultan Agung. </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </page_footer>
    
</page>