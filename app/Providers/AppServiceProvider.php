public function register() {
    $this->app->bind(\App\Repositories\UserRepository::class, function ($app) {
        return new \App\Repositories\UserRepository();
    });
}
