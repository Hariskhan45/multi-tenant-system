# eSchool Registeration Admin

eSchool Registration Admin Service.

## Development running

```bash
# 1. copy env file and adjust if needed
cp ./.env.example ./.env

# 2. run base containers (db, cache, storage, app, webserver) (if didn't run yet)
docker network create eschool-network
docker compose -f docker-compose.es-base.yml up -d

# 3. run app containers
docker compose -f docker-compose.es-reg-admin.yml up -d

# 4. run migration (and seed optional)
docker exec -ti es-reg-admin php artisan migrate
docker exec -ti es-reg-admin php artisan migrate --database=learning_pgsql --path=database/migrations/learning
docker exec -ti es-reg-admin php artisan db:seed
# 5. stop all containers
docker compose -f docker-compose.es-base.yml -f docker-compose.es-reg-admin.yml down
```

Run without docker:
```bash
php artisan serve --port=8000
```

Access [http://localhost:8000](http://localhost:8000/)

## Run command inside the docker container (app container)

After running the docker-compose you can execute commands inside the application container using:
```bash
docker exec -ti <-CONTAINER-NAME-> <-YOUR-COMMAND->
```

Example:
```bash
docker exec -ti es-reg-admin php artisan cache:clear
```


## Users
```
$Users = [
    [
        'directorate' => '-',
        'username' => 'superadmin',
        'password' => '7#RnYT1A56vQ2zD8',
    ],
    [
        'directorate' => 'الأنبار',
        'username' => 'anbar-admin',
        'password' => 'Tg7#SDbnm6R9^vM1',
    ],
    [
        'directorate' => 'البصرة',
        'username' => 'basra-admin',
        'password' => '4#MxPF2H78bK5sT9',
    ],
    [
        'directorate' => 'القادسية',
        'username' => 'qadisiyah-admin',
        'password' => 'yZ1@pW8E4K3cM0X2',
    ],
    [
        'directorate' => 'الرصافة الأولى',
        'username' => 'rusafa1-admin',
        'password' => 'bR7&G5Kx92Pw4D1N',
    ],
    [
        'directorate' => 'الرصافة الثانية',
        'username' => 'rusafa2-admin',
        'password' => 'L4@Z1tM8N7B2pD5R',
    ],
    [
        'directorate' => 'الرصافة الثالثة',
        'username' => 'rusafa3-admin',
        'password' => '3Pf^sM5T8K1B7N9R',
    ],
    [
        'directorate' => 'الكرخ الأولى',
        'username' => 'karkh1-admin',
        'password' => 'lM1@Z9D8N2K7B6R3',
    ],
    [
        'directorate' => 'الكرخ الثانية',
        'username' => 'karkh2-admin',
        'password' => 'cP3^H6T1B8N7Z9R2',
    ],
    [
        'directorate' => 'الكرخ الثالثة',
        'username' => 'karkh3-admin',
        'password' => 'zW5*Y6M8N2B7Z9R1',
    ],
    [
        'directorate' => 'المثنى',
        'username' => 'muthanna-admin',
        'password' => 'pL8#sV1B3N6R9^vQ',
    ],
    [
        'directorate' => 'النجف',
        'username' => 'najaf-admin',
        'password' => 'jX7$W3D1M5T8K1Z0',
    ],
    [
        'directorate' => 'بابل',
        'username' => 'babylon-admin',
        'password' => 'hT9&Z1D8N7B2pF5R',
    ],
    [
        'directorate' => 'ديالى',
        'username' => 'diyala-admin',
        'password' => 'gZ2@W6T8K1B7N9R3',
    ],
    [
        'directorate' => 'ذي قار',
        'username' => 'dhiqar-admin',
        'password' => 'mQ4$H6M8N7K2pZ5R',
    ],
    [
        'directorate' => 'صلاح الدين',
        'username' => 'salahaddin-admin',
        'password' => 'nV3$Y2M9K8B7Z1R6',
    ],
    [
        'directorate' => 'كربلاء',
        'username' => 'karbala-admin',
        'password' => 'lJ6^Z2D1N5T8K1B4',
    ],
    [
        'directorate' => 'كركوك',
        'username' => 'kirkuk-admin',
        'password' => 'sK8*H6M8N2B5Z9R3',
    ],
    [
        'directorate' => 'ميسان',
        'username' => 'maysan-admin',
        'password' => 'fT5$Z6M1N7K2pD5R',
    ],
    [
        'directorate' => 'نينوى',
        'username' => 'nineveh-admin',
        'password' => 'vC4@H1M8N7K2B5Z9',
    ],
    [
        'directorate' => 'واسط',
        'username' => 'wasit-admin',
        'password' => 'wP3*Y6T1K8B7Z2R9',
    ],
];
```

