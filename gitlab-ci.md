# install docker
- sudo apt-get update
- sudo apt-get install \
    apt-transport-https \
    ca-certificates \
    curl \
    gnupg-agent \
    software-properties-common
- curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo apt-key add -
- sudo add-apt-repository \
   "deb [arch=amd64] https://download.docker.com/linux/ubuntu \
   $(lsb_release -cs) \
   stable"
- sudo apt-get update
- sudo apt-get install docker-ce docker-ce-cli containerd.io
- sudo usermod -aG docker $USER

# install docker-compose
- sudo curl -L "https://github.com/docker/compose/releases/download/1.24.0/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
- sudo chmod +x /usr/local/bin/docker-compose
- sudo curl -L https://raw.githubusercontent.com/docker/compose/1.24.0/contrib/completion/bash/docker-compose -o /etc/bash_completion.d/docker-compose

# install gitlab runner
- curl -L https://packages.gitlab.com/install/repositories/runner/gitlab-runner/script.deb.sh | sudo bash
- sudo apt-get install gitlab-runner
- sudo gitlab-runner stop
- sudo gitlab-runner uninstall
- sudo gitlab-runner install --user=$USER --working-directory=$HOME
- sudo gitlab-runner start
- sudo apt-mark hold gitlab-runner

# register gitlab runner
- sudo gitlab-runner register
- Please enter the gitlab-ci coordinator URL (e.g. https://gitlab.com )
  > https://gitlab.com
- Please enter the gitlab-ci token for this runner
  > xxx
- Please enter the gitlab-ci description for this runner
  > rsigm
- Please enter the gitlab-ci tags for this runner (comma separated):
  > rsigm
- Please enter the executor: ssh, docker+machine, docker-ssh+machine, kubernetes, docker, parallels, virtualbox, docker-ssh, shell:
  > shell

# install php and composer
- sudo apt install curl php-cli php-mbstring git unzip php-xml
- curl -sS https://getcomposer.org/installer -o composer-setup.php
- sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer

# install deps
- sudo apt-get install -y build-essential python

# install docker machine
- curl -L https://github.com/docker/machine/releases/download/v0.16.1/docker-machine-`uname -s`-`uname -m` >/tmp/docker-machine &&chmod +x /tmp/docker-machine && sudo cp /tmp/docker-machine /usr/local/bin/docker-machine
- sudo curl -L https://raw.githubusercontent.com/docker/machine/v0.16.1/contrib/completion/bash/docker-machine-prompt.bash -o /etc/bash_completion.d/docker-machine-prompt.bash
- sudo curl -L https://raw.githubusercontent.com/docker/machine/v0.16.1/contrib/completion/bash/docker-machine-wrapper.bash -o /etc/bash_completion.d/docker-machine-wrapper.bash
- sudo curl -L https://raw.githubusercontent.com/docker/machine/v0.16.1/contrib/completion/bash/docker-machine.bash -o /etc/bash_completion.d/docker-machine.bash
- add to .bashrc
```
source /etc/bash_completion.d/docker-machine-prompt.bash
```

# setup prod app server
- create lightsail with ubuntu 18.04 and static ip
- enable port 2376 and 8080 on lightsail firewall
- convert lightsail private key to openssh key using putty, transfer to ~/.ssh/private_keys/
- chmod 400 [private_key]
- add lightsail to docker-machine host
```
docker-machine create \
--driver generic \
--generic-ip-address=18.138.26.188 \
--generic-ssh-key ~/.ssh/private_keys/RSIGMMutuProd \
RSIGM-Mutu-Prod
```

- create lightsail DB
- username : rsigmmutu
- password : passwordrsigmmutu
- dbname : dbrsigmmutu
