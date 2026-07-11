<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeTraitCommand extends Command
{
    protected $signature = 'make:trait
                            {name : The name of the trait}
                            {--f|force : Overwrite existing trait if it exists}';

    protected $description = 'Create a new trait in the App\Traits namespace';

    public function handle(): int
    {
        $traitName = $this->getTraitName();
        $filePath = $this->getFilePath($traitName);

        if ($this->shouldAbort($filePath)) {
            return self::FAILURE;
        }

        $this->createTraitDirectoryIfNeeded();
        $this->createTraitFile($traitName, $filePath);

        $this->info(sprintf('Trait [%s] created successfully.', $filePath));

        return self::SUCCESS;
    }

    protected function getTraitName(): string
    {
        return Str::studly($this->argument('name'));
    }

    protected function getFilePath(string $traitName): string
    {
        return app_path('Traits/'.$traitName.'.php');
    }

    protected function shouldAbort(string $filePath): bool
    {
        if (! $this->option('force') && File::exists($filePath)) {
            $this->error('Trait already exists! Use --force to overwrite.');
            return true;
        }

        return false;
    }

    protected function createTraitDirectoryIfNeeded(): void
    {
        if (! File::isDirectory(app_path('Traits'))) {
            File::makeDirectory(app_path('Traits'));
        }
    }

    protected function createTraitFile(string $traitName, string $filePath): void
    {
        $stub = $this->generateStub($traitName);
        File::put($filePath, $stub);
    }

    protected function generateStub(string $traitName): string
    {
        return <<<EOT
<?php

namespace App\Traits;

trait {$traitName}
{
    // Add your trait methods here
}
EOT;
    }
}