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
 * Request for getContribution: Get a Contribution
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcontribution
 */
class GetContributionRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $accessToken;
    /** @var string Global Counter Model Name */
    private $counterName;
    /** @var string Target ID */
    private $targetId;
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
     * @return GetContributionRequest
     */
	public function withNamespaceName(?string $namespaceName): GetContributionRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null User ID */
	public function getAccessToken(): ?string {
		return $this->accessToken;
	}
    /** @param string|null $accessToken User ID */
	public function setAccessToken(?string $accessToken) {
		$this->accessToken = $accessToken;
	}
    /**
     * @param string|null $accessToken User ID
     * @return GetContributionRequest
     */
	public function withAccessToken(?string $accessToken): GetContributionRequest {
		$this->accessToken = $accessToken;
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
     * @return GetContributionRequest
     */
	public function withCounterName(?string $counterName): GetContributionRequest {
		$this->counterName = $counterName;
		return $this;
	}
    /** @return string|null Target ID */
	public function getTargetId(): ?string {
		return $this->targetId;
	}
    /** @param string|null $targetId Target ID */
	public function setTargetId(?string $targetId) {
		$this->targetId = $targetId;
	}
    /**
     * @param string|null $targetId Target ID
     * @return GetContributionRequest
     */
	public function withTargetId(?string $targetId): GetContributionRequest {
		$this->targetId = $targetId;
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
     * @return GetContributionRequest
     */
	public function withSeason(?int $season): GetContributionRequest {
		$this->season = $season;
		return $this;
	}

    public static function fromJson(?array $data): ?GetContributionRequest {
        if ($data === null) {
            return null;
        }
        return (new GetContributionRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withAccessToken(array_key_exists('accessToken', $data) && $data['accessToken'] !== null ? $data['accessToken'] : null)
            ->withCounterName(array_key_exists('counterName', $data) && $data['counterName'] !== null ? $data['counterName'] : null)
            ->withTargetId(array_key_exists('targetId', $data) && $data['targetId'] !== null ? $data['targetId'] : null)
            ->withSeason(array_key_exists('season', $data) && $data['season'] !== null ? $data['season'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "accessToken" => $this->getAccessToken(),
            "counterName" => $this->getCounterName(),
            "targetId" => $this->getTargetId(),
            "season" => $this->getSeason(),
        );
    }
}