<?php

use Illuminate\Support\Facades\File;

$customStubs = [];

afterEach(function () use (&$customStubs) {
    foreach ($customStubs as $path) {
        File::delete($path);
    }

    $customStubs = [];
});

it('uses a published stub from the publish path', function () use (&$customStubs) {
    $publishPath = $this->app->basePath(config('makers.publish.path'));
    $targetPath = $this->app->basePath('app/Actions');

    File::ensureDirectoryExists($publishPath);
    File::deleteDirectory($targetPath);

    $customStubs[] = $stub = $publishPath . '/action.stub';

    File::put($stub, "<?php\n\nnamespace {{namespace}};\n\n// custom published stub\nclass {{class}}\n{\n}\n");

    $this->artisan('make:action Test')->assertExitCode(0);

    expect(File::get($targetPath . '/TestAction.php'))->toContain('// custom published stub');
});

it('respects a custom publish path', function () use (&$customStubs) {
    config(['makers.publish.path' => 'stubs/custom-makers']);

    $publishPath = $this->app->basePath('stubs/custom-makers');
    $targetPath = $this->app->basePath('app/Actions');

    File::ensureDirectoryExists($publishPath);
    File::deleteDirectory($targetPath);

    $customStubs[] = $stub = $publishPath . '/action.stub';

    File::put($stub, "<?php\n\nnamespace {{namespace}};\n\n// custom path stub\nclass {{class}}\n{\n}\n");

    $this->artisan('make:action Test')->assertExitCode(0);

    expect(File::get($targetPath . '/TestAction.php'))->toContain('// custom path stub');
});

it('ignores stubs in the root stubs directory such as those from laravel stub:publish', function () use (&$customStubs) {
    $rootStubs = $this->app->basePath('stubs');
    $targetPath = $this->app->basePath('app/Enums');

    File::ensureDirectoryExists($rootStubs);
    File::delete($this->app->basePath(config('makers.publish.path')) . '/enum.stub');
    File::deleteDirectory($targetPath);

    $customStubs[] = $stub = $rootStubs . '/enum.stub';

    File::put($stub, "<?php\n\nnamespace {{ namespace }};\n\n// laravel framework enum stub\nenum {{ class }}\n{\n}\n");

    $this->artisan('make:enum Test')->assertExitCode(0);

    expect(File::get($targetPath . '/TestEnum.php'))
        ->not->toContain('// laravel framework enum stub')
        ->toBe(str_replace(
            ['{{namespace}}', '{{class}}'],
            ['App\\Enums', 'TestEnum'],
            File::get(__DIR__ . '/../stubs/enum.stub')
        ));
});
