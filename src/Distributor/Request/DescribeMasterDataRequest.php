<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Distributor\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\Distributor\Model\MasterDataTarget;

/**
 * Request for describeMasterData: List the master data of the specified namespaces in bulk
 *
 * @see https://docs.gs2.io/api_reference/distributor/sdk/#describemasterdata
 */
class DescribeMasterDataRequest extends Gs2BasicRequest {
    /** @var array List of namespaces whose master data is fetched */
    private $targets;
    /** @var string Token specifying the position from which to start acquiring data */
    private $pageToken;
    /** @return array|null List of namespaces whose master data is fetched */
	public function getTargets(): ?array {
		return $this->targets;
	}
    /** @param array|null $targets List of namespaces whose master data is fetched */
	public function setTargets(?array $targets) {
		$this->targets = $targets;
	}
    /**
     * @param array|null $targets List of namespaces whose master data is fetched
     * @return DescribeMasterDataRequest
     */
	public function withTargets(?array $targets): DescribeMasterDataRequest {
		$this->targets = $targets;
		return $this;
	}
    /** @return string|null Token specifying the position from which to start acquiring data */
	public function getPageToken(): ?string {
		return $this->pageToken;
	}
    /** @param string|null $pageToken Token specifying the position from which to start acquiring data */
	public function setPageToken(?string $pageToken) {
		$this->pageToken = $pageToken;
	}
    /**
     * @param string|null $pageToken Token specifying the position from which to start acquiring data
     * @return DescribeMasterDataRequest
     */
	public function withPageToken(?string $pageToken): DescribeMasterDataRequest {
		$this->pageToken = $pageToken;
		return $this;
	}

    public static function fromJson(?array $data): ?DescribeMasterDataRequest {
        if ($data === null) {
            return null;
        }
        return (new DescribeMasterDataRequest())
            ->withTargets(!array_key_exists('targets', $data) || $data['targets'] === null ? null : array_map(
                function ($item) {
                    return MasterDataTarget::fromJson($item);
                },
                $data['targets']
            ))
            ->withPageToken(array_key_exists('pageToken', $data) && $data['pageToken'] !== null ? $data['pageToken'] : null);
    }

    public function toJson(): array {
        return array(
            "targets" => $this->getTargets() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getTargets()
            ),
            "pageToken" => $this->getPageToken(),
        );
    }
}