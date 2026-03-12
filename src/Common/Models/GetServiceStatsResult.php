<?php

namespace AzureOSS\Storage\Common\Models;

use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\Internal\Utilities;

class GetServiceStatsResult
{
    private string $status;

    private \DateTime $lastSyncTime;

    /**
     * Creates object from $parsedResponse.
     *
     * @internal
     *
     * @param array $parsedResponse XML response parsed into array.
     *
     * @return \AzureOSS\Storage\Common\Models\GetServiceStatsResult
     */
    public static function create(array $parsedResponse): GetServiceStatsResult
    {
        $result = new GetServiceStatsResult();
        if (Utilities::arrayKeyExistsInsensitive(
            Resources::XTAG_GEO_REPLICATION,
            $parsedResponse,
        )) {
            $geoReplication = $parsedResponse[Resources::XTAG_GEO_REPLICATION];
            if (Utilities::arrayKeyExistsInsensitive(
                Resources::XTAG_STATUS,
                $geoReplication,
            )) {
                $result->setStatus($geoReplication[Resources::XTAG_STATUS]);
            }

            if (Utilities::arrayKeyExistsInsensitive(
                Resources::XTAG_LAST_SYNC_TIME,
                $geoReplication,
            )) {
                $lastSyncTime = $geoReplication[Resources::XTAG_LAST_SYNC_TIME];
                $result->setLastSyncTime(Utilities::convertToDateTime($lastSyncTime));
            }
        }

        return $result;
    }

    /**
     * Gets status of the result.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * Gets the last sync time.
     *
     * @return \DateTime
     */
    public function getLastSyncTime(): \DateTime
    {
        return $this->lastSyncTime;
    }

    /**
     * Sets status of the result.
     */
    protected function setStatus($status): void
    {
        $this->status = $status;
    }

    /**
     * Sets the last sync time.
     */
    protected function setLastSyncTime(\DateTime $lastSyncTime): void
    {
        $this->lastSyncTime = $lastSyncTime;
    }
}
