## Prerequisites:

### Chrome driver
- chromedriver should be in the folder: I:\Quality\ChromeDriver\105.0.5195.52
- chromedriver should be running by script: 
  Q:\ChromeDriver\110.0.5481.77\chromedriver --url-base=/wd/hub
  
### Used PHP libraries
- [imagick](https://imagemagick.org/) to work with PDFs.
  DLLs for different versions are stored in `tests\Support\Tools\php_imagick`.
- [mailparse](https://www.php.net/manual/en/book.mailparse.php)  to get content of emails 
  DLLs for different versions are stored in `tests\Support\Tools\mailparse`.

### External tools
- [nircmd](https://www.nirsoft.net/utils/nircmd.html) located in ``

## Tests to run

All NR tests are gathered in PS1 files at `nightRegression1.ps1` - `nightRegression19.ps1`
All specific sets are:
- `tests\BatchFilesRegression\mpnPayments.ps1`
- `tests\BatchFilesRegression\mpnRegistrations.ps1`
- `tests\BatchFilesRegression\slcRegistrations.ps1`
- `tests\BatchFilesRegression\slcLeadSales.ps1`
and others in this folder.

## Jenkins

### General info

dashboard: [intest1:8080](http://intest1:8080/)\
location : Intest1 Windows service "Jenkins Automation Server" in `C:\Program Files\Jenkins\jenkins.exe`\
jobs log: `C:\Users\test\AppData\Local\Jenkins\.jenkins\jobs`\
also:     `\\intest1\jobs`\

### Developers jobs

Designed to run and test the branch.\
Every developer has its own job: [Jonny](http://intest1:8080/job/DeveloperTests/job/Jonny%20Feature%20test/build?delay=0sec)


## VM infrastructure
 
We have 27 VM on 2 servers: Inmarket22 and Insvr12
Intest1 - Windows server
Intest3 - Windows 11 Pro is in Domain and domain user `test`.
Intest2, Intest4-Intest27 - Windows 11 Pro are non-domain with local user `test`.
RAM: 3Gb - enough to run tests.
CPU: 20 cores for every machine
SSD: 128 GB without auto-extension, except Intest1.
Machines with WSL installed: `Intest22`, `Intest24`


### To run ONLY one test:
```
./rtd tests\mpn.acceptance\_TempFunctionsCest.php
```
or
```
php $Env:codecept run tests\mpn.acceptance\_TempFunctionsCest.php --steps
```
or
```
php vendor/bin/codecept run tests\mpn.acceptance\_TempFunctionsCest.php --steps
```

## To rebuild helpers:
- php vendor/bin/codecept build
  result:  -> AcceptanceTesterActions.php generated successfully. 99 methods added

## Grafana

Server address: [intest1:3000](http://intest1:3000)\
Service       : Windows service 'Grafana' on `Intest1` path: `C:\Program Files\GrafanaLabs\svc-12.1.1.0\nssm.exe`

## Errors storage

location: `Intest1` \
path:     `c:\TestRunErrors`\
also:     `\\intest1\TestRunErrors`\
also:     `![http://intest1/e](http://intest1/e/intest17/phrasefounderror_2025.09.08_024353_fullscreen.png)`\
structure: each VM has its own subfolder to not overload one common folder\


## Codeception test framework

vendor\codeception\module-db\src\Codeception\Module\Db.php

composer require phpstan/phpstan --dev 
php vendor/bin/codecept build  
composer dump-autoload 

as php developer I want to check all code in project to check with phpStan before commit. I use windows GIT and vscode as a system to commit changes. I want to make impossible to commit if phpstan check is not fully successful.

Link the Script as a Hook:
mklink .git\hooks\pre-commit C:\Server\awrk\InMarket\LoanDB\_GIT\LoanDB-Test\vscode\pre-commit.sh


WSL
cd /mnt/c/Server/awrk/InMarket/LoanDB/_GIT

Exec dbo stored procedure (Var type)
```
Select dbo.NextRepaymentDueDate(101, '12:00:00 AM')
```
If it is not a function, then:   (in SQL Server Management Studio)
EXEC dbo.AccountGetData 101 

### Jenkins Schedule 
1:45 PM – System Reboot – (3,4,7,8) \
2:00 PM – GenerateAccountFixtures (7 & 8) \
2:10 PM – Smoke Tests (3 & 4) \
5:25 PM – System Reboot (From 2 to 19) \
5:35 PM – Update Full MPN and SLC (All)\
6:10 PM – Update Access Files (All) \
6:30 PM – Night Regressions

### DBeaver configs to all DBs
from     : `q:\SQL\.dbeaver\` 
copied to: `\\infiler1\folders\kiran\AppData\DBeaverData\workspace6\General\.dbeaver\`
and        `c:\Users\test\AppData\Roaming\DBeaverData\workspace6\General\.dbeaver\`

### Accounts
Docker account
email:    `alex@office.inmarket.com.au`

username: `alexDockerMaster`

password: `RuleTheDockerDev2020`

Microsoft account
email:    `testWinAI@outlook.com`
password: `workWithAIToTest2025`
PIN:      `3142`
used in Windows 11 VM on Insrvr12, but now doing nothing

## AI in VsCode

Server works as regular application LMStudio on `Insrvr12` under user `test` path `C:\Users\test\AppData\Local\Programs\LM Studio\LM Studio.exe`
Session is not auto-started because of Windows Server system. That is why auto login done on Intest2 as an RDP connection at the start in scheduled tasks. 

Extension: Continue
Config is stored in this project. Path `AiAssistant\config.yaml`.
It must be mapped to the user folder to be auto-updated.
```cmd
mklink C:\Users\alex\.continue\config.yaml C:\Server\awrk\InMarket\LoanDB\_GIT\LoanDB-Test\AiAssistant\config.yaml
```


### Useful links

folder: `C:\Server\awrk\InMarket\LoanDB\_GIT\LoanDB-Test\tests\BatchFilesRegression\Links`\
It contains:
- rdp to all 27 envs
- Jenkins start
- Logs folder link
- copy code to evs links (deprecated)
- link RDCMan - with connection at `tests\BatchFilesRegression\RDPs to Intests\RDPmanagerList.rdg`
- sync chrome driver script
- enter Pressing script


we store gitTagInfo.json in _GIT folder to quickly show what branches system is on.
