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
                            <div style="margin-top:20px;">Terimakasih telah melakukan pengisian saldo Rp. {{ number_format($mail['logDeposit']->deposit_in) }} pada tanggal {{ Carbon\Carbon::create(date('Y-m-d', strtotime($mail['logDeposit']->created_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}, <br> Untuk saat ini saldo anda Rp. {{ number_format( $mail['user']->deposit + $mail['logDeposit']->deposit_in) }}.</div>
                            <div style="margin-top:40px;"> Terima Kasih,</div>
                            <div>SIM RSIGM Sultan Agung Semarang. </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </page_footer>
    
</page>