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

namespace Gs2\GlobalCounter\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for getCounters: Get Global Counters for several targets at once
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcounters
 */
class GetCountersRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Global Counter Model Name */
    private $counterName;
    /** @var array List of target IDs */
    private $targetIds;
    /** @var int Season (the current season when omitted) */
    private $season;
    /** @return string|null Namespace name */
	public function getNamespaceName(): ?string {
		return $this->namespaceName;
	}
    /** @param string|null $namespaceName Namespace name */
	public function setNamespaceName(?string $namespaceName) {
		$this->namespaceName = $namespaceName;
	}
    /**
     * @param string|null $namespaceName Namespace name
     * @return GetCountersRequest
     */
	public function withNamespaceName(?string $namespaceName): GetCountersRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Global Counter Model Name */
	public function getCounterName(): ?string {
		return $this->counterName;
	}
    /** @param string|null $counterName Global Counter Model Name */
	public function setCounterName(?string $counterName) {
		$this->counterName = $counterName;
	}
    /**
     * @param string|null $counterName Global Counter Model Name
     * @return GetCountersRequest
     */
	public function withCounterName(?string $counterName): GetCountersRequest {
		$this->counterName = $counterName;
		return $this;
	}
    /** @return array|null List of target IDs */
	public function getTargetIds(): ?array {
		return $this->targetIds;
	}
    /** @param array|null $targetIds List of target IDs */
	public function setTargetIds(?array $targetIds) {
		$this->targetIds = $targetIds;
	}
    /**
     * @param array|null $targetIds List of target IDs
     * @return GetCountersRequest
     */
	public function withTargetIds(?array $targetIds): GetCountersRequest {
		$this->targetIds = $targetIds;
		return $this;
	}
    /** @return int|null Season (the current season when omitted) */
	public function getSeason(): ?int {
		return $this->season;
	}
    /** @param int|null $season Season (the current season when omitted) */
	public function setSeason(?int $season) {
		$this->season = $season;
	}
    /**
     * @param int|null $season Season (the current season when omitted)
     * @return GetCountersRequest
     */
	public function withSeason(?int $season): GetCountersRequest {
		$this->season = $season;
		return $this;
	}

    public static function fromJson(?array $data): ?GetCountersRequest {
        if ($data === null) {
            return null;
        }
        return (new GetCountersRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withCounterName(array_key_exists('counterName', $data) && $data['counterName'] !== null ? $data['counterName'] : null)
            ->withTargetIds(!array_key_exists('targetIds', $data) || $data['targetIds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['targetIds']
            ))
            ->withSeason(array_key_exists('season', $data) && $data['season'] !== null ? $data['season'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "counterName" => $this->getCounterName(),
            "targetIds" => $this->getTargetIds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getTargetIds()
            ),
            "season" => $this->getSeason(),
        );
    }
}