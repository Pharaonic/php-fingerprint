## Upgrade Guide

Every release of this line requires PHP 8.6, and every release keeps canonical format `v1`: a fingerprint stored with an earlier 8.6.x release, or with the same data on another PHP line, still verifies after an upgrade. The full list of changes is in the [changelog]({package.githubUrl}/blob/8.6.x/CHANGELOG.md).

### Upgrading to 8.6.0

8.6.0 is the first release of this line, with the same classes, methods and output as 8.5.1. Require PHP 8.6 and update the package; [Installation](#installation) lists what changes when you come from an older line.

Coming from 8.5.0 or an older line, two more things changed, and neither needs a change in your code.

The exception contract now lives under `Contracts`. `Pharaonic\Fingerprint\Contracts\FingerprintException` is its name from now on, and the original `Pharaonic\Fingerprint\Exceptions\FingerprintException` still works: every exception implements both, so existing `catch` blocks keep catching everything.

```php title="index.php"
use Pharaonic\Fingerprint\Contracts\FingerprintException;
use Pharaonic\Fingerprint\Fingerprint;

try {
    $fingerprint = Fingerprint::make($value);
} catch (FingerprintException $exception) {
    // every exception this package throws
}
```

The package's internal classes moved from `Support` to `Canonical`, `Rules` and `Hashing`. They were never part of the public API, so this only matters if your code used them directly.
