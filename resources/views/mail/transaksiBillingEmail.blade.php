<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>

<page backbottom="7mm" backtop="45mm">

    <page_footer>
        <div>
            <table cellpadding="0" cellspacing="0" style="margin-top:30px;">
                <tr>
                    <td>
                        <div style="padding: 0px 40px;">
                            <div>Dear {{ $mail['user']->name }},</div>
                            <div style="margin-top:20px;">Berikut Kami lampirkan Invoice untuk pembayaran billing.</div>
                            <div style="margin-top:40px;"> Terima Kasih,</div>
                            <div>SIM RSIGM Sultan Agung Semarang. </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </page_footer>
    
</page>