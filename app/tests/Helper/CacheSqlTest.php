<?php

namespace Tests\Helper;

use App\Helper\CacheSql;
use PHPUnit\Framework\TestCase;

class CacheSqlTest extends TestCase {

    private $cacheDir = 'test_cache';
    private $cache;

    protected function setUp(): void
    {
        // Crée un nouveau répertoire de cache pour chaque test
        $this->cache = new CacheSql($this->cacheDir);
    }

    protected function tearDown(): void
    {
        // Nettoie le répertoire de cache après chaque test
        $this->cache->clear();
        rmdir($this->cacheDir);
    }

    /**
     * Ce test vérifie que les données sont correctement mises en cache avec la méthode `set()` et qu'elles peuvent être récupérées avec la méthode `get()`
     * @return void
     */
    public function testSetAndGet()
    {
        // Tester la mise en cache de données
        $key = 'test_key';
        $data = ['foo' => 'bar'];

        $this->cache->set($key, $data, 3600);

        // Récupérer les données et vérifier leur validité
        $cachedData = $this->cache->get($key);
        $this->assertEquals($data, $cachedData);
    }

    /**
     * Ce test vérifie qu'une tentative de récupération d'une clé inexistante renvoie `null`
     * @return void
     */
    public function testGetNonExistentKey()
    {
        // Tester la récupération de données pour une clé inexistante
        $key = 'non_existent_key';
        $cachedData = $this->cache->get($key);
        $this->assertNull($cachedData);
    }

    /**
     * Ce test vérifie qu'un cache expiré est correctement supprimé et renvoie `null` lorsqu'on essaie de le récupérer
     * @return void
     */
    public function testGetExpiredCache()
    {
        // Tester la gestion du cache expiré
        $key = 'test_expired_key';
        $data = ['foo' => 'bar'];
        
        $this->cache->set($key, $data, -1); // TTL de -1 pour rendre le cache expiré immédiatement

        // Vérifier que les données sont supprimées après expiration
        $cachedData = $this->cache->get($key);
        $this->assertNull($cachedData);
    }

    /**
     * Ce test vérifie que la méthode `delete()` supprime correctement une entrée de cache spécifique
     * @return void
     */
    public function testDelete()
    {
        // Tester la suppression du cache
        $key = 'test_delete_key';
        $data = ['foo' => 'bar'];

        $this->cache->set($key, $data);
        $this->cache->delete($key);

        // Vérifier que le cache a été supprimé
        $cachedData = $this->cache->get($key);
        $this->assertNull($cachedData);
    }

    /**
     * Ce test vérifie que la méthode `clear()` supprime toutes les entrées de cache stockées dans le répertoire de cache
     * @return void
     */
    public function testClear()
    {
        // Tester la suppression de tous les caches
        $key1 = 'test_key_1';
        $data1 = ['foo' => 'bar'];
        $key2 = 'test_key_2';
        $data2 = ['baz' => 'qux'];

        // Stocker deux entrées en cache
        $this->cache->set($key1, $data1);
        $this->cache->set($key2, $data2);

        // Vider le cache
        $this->cache->clear();

        // Vérifier que les deux clés ont été supprimées
        $this->assertNull($this->cache->get($key1));
        $this->assertNull($this->cache->get($key2));
    }

    /*
        * Ce test vérifie que le fichier cache est bien créé lorsque la méthode `set()` est appelée
        * @return void
        
    public function testCacheFileCreated()
    {
        // Tester si le fichier cache est bien créé
        $key = 'test_key_for_file_creation';
        $data = ['foo' => 'bar'];

        $this->cache->set($key, $data);

        $cacheFilePath = $this->cache->getCacheFilePath($key);

        $this->assertFileExists($cacheFilePath);
    }
    */
}