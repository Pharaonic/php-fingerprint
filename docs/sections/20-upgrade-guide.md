## Upgrade Guide

Every release of this line requires PHP 8.4, and every release keeps canonical format `v1`: a fingerprint stored with an earlier 8.4.x release, or with the same data on another PHP line, still verifies after an upgrade. The full list of changes is in the [changelog]({package.githubUrl}/blob/8.4.x/CHANGELOG.md).

### Upgrading to 8.4.1

Nothing changes in your code.

The exception contract now lives under `Contracts`. `Pharaonic\Fingerprint\Contracts\FingerprintException` is its name from now on, and the original `Pharaonic\Fingerprint\Exceptions\FingerprintException` still works: every exception implements both, so existing `catch` blocks keep catching everything.

```php title="index.php"
use Pharaonic\Fingerprint\Contracts\FingerprintException;
use Pharaonic\Fingerprint\Fingerprint;

try {
    Fingerprint::make(NAN);
} catch (FingerprintException $exception) {
    // every exception this package throws
}
```

The package's internal classes moved from `Support` to `Canonical`, `Rules` and `Hashing`. They were never part of the public API, so this only matters if your code used them directly.

:::info Other releases
8.4.0 is the first release of this line.
:::
