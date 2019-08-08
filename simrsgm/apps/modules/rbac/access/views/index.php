<div class="m-login__container">
    <div class="m-login__logo">
        <a href="#">
            <img src="<?= base_url('assets/img/logo.png'); ?>" style="height: 100px;">
        </a>
    </div>
    <div class="m-login__signin">      
        <div class="m-login__head">
            <h3 class="m-login__title">
                <?=$this->apps->logintitle;?>
            </h3>
            <div class="m-login__desc">
                <?=$this->apps->logindesc;?>
            </div>
        </div>
        <?php
        $attributes = array(
            'id' => 'form_login'
            , 'name' => 'form_login'
            , 'class' => 'm-login__form m-form');
        echo form_open('access/login', $attributes);
        ?>  
        <div class="form-group m-form__group">
            <?php
                echo form_input($form['username']);
                echo form_error('username', '<div class="note">', '</div>');
            ?>
        </div>
        <div class="form-group m-form__group">
            <?php
                echo form_input($form['password']);
                echo form_error('password', '<div class="note">', '</div>');
            ?>
        </div>
        <div class="row m-login__form-sub">
            <div class="col m--align-left m-login__form-left">
                <label class="m-checkbox  m-checkbox--focus">
                    <input type="checkbox" name="remember">
                    Remember me
                    <span></span>
                </label>
            </div>
            <div class="col m--align-right m-login__form-right">
                <a href="javascript:;" id="m_login_forget_password" class="m-link">
                    Lupa Password ?
                </a>
            </div>
        </div>
        <div class="m-login__form-action">
            <button type="submit" value="login" name="submit" id="submit" class="btn btn-success m-btn m-btn--pill btn-sm btn-block">
                Masuk
            </button>
        </div>
        <?php
        echo form_close();
        ?>
    </div>
    <div class="m-login__forget-password">
        <div class="m-login__head">
            <h3 class="m-login__title">
                Lupa Password ?
            </h3>
            <div class="m-login__desc">
                Masukkan nama pengguna untuk mereset password
            </div>
        </div>
        <?php
            $attributes_forget = array(
                'id' => 'form_recover'
                , 'name' => 'form_recover'
                , 'class' => 'm-login__form m-form');
            echo form_open('access/recover',$attributes_forget); 
        ?>        
            <div class="form-group m-form__group">
                <?php
                    echo form_input($form['username']);
                    echo form_error('username', '<div class="note">', '</div>');
                ?>
            </div>
            <div class="m-login__form-action">
                <button type="submit" value="login" name="submit" id="submit-recover-password"  class="btn btn-success m-btn m-btn--pill btn-sm m-btn--custom m-btn--air  m-login__btn m-login__btn--primaryr">
                    Reset Password
                </button>
                &nbsp;&nbsp;
                <button id="m_login_forget_password_cancel" class="btn btn-outline-secondary m-btn m-btn--pill btn-sm m-btn--custom m-login__btn">
                    Cancel
                </button>
            </div>
        <?php
            echo form_close();
        ?>
    </div>
    <div class="m-login__account">
        <?php echo $this->apps->copyright . " - " . $this->apps->kd_cabang; ?> &copy; <?=(date('Y')<='2018') ? '2018' : '2018 - ' . date('Y');?>
        <small>
            <?php echo (ENVIRONMENT === 'development') ? ' <br> | Engine Ver : ' . CI_VERSION . ' | Server Ver : ' . phpversion() : ""; ?>
        </small>
        <br>
        <small>
            Tampilan Terbaik Gunakan 
            <a style="color:#536c79;text-decoration: underline;" href="https://www.google.com/chrome/browser/desktop/" target="blank">Google Chrome</a> 
            Terbaru
        </small>
    </div>
</div>
