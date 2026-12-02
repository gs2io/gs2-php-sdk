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

namespace Gs2\Experience\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for setLevelSync: Set the slots of Level Sync
 *
 * @see https://docs.gs2.io/api_reference/experience/sdk/#setlevelsync
 */
class SetLevelSyncRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $accessToken;
    /** @var string Experience Model name */
    private $experienceName;
    /** @var array Property IDs in the slots */
    private $propertyIds;
    /** @var string */
    private $duplicationAvoider;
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
     * @return SetLevelSyncRequest
     */
	public function withNamespaceName(?string $namespaceName): SetLevelSyncRequest {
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
     * @return SetLevelSyncRequest
     */
	public function withAccessToken(?string $accessToken): SetLevelSyncRequest {
		$this->accessToken = $accessToken;
		return $this;
	}
    /** @return string|null Experience Model name */
	public function getExperienceName(): ?string {
		return $this->experienceName;
	}
    /** @param string|null $experienceName Experience Model name */
	public function setExperienceName(?string $experienceName) {
		$this->experienceName = $experienceName;
	}
    /**
     * @param string|null $experienceName Experience Model name
     * @return SetLevelSyncRequest
     */
	public function withExperienceName(?string $experienceName): SetLevelSyncRequest {
		$this->experienceName = $experienceName;
		return $this;
	}
    /** @return array|null Property IDs in the slots */
	public function getPropertyIds(): ?array {
		return $this->propertyIds;
	}
    /** @param array|null $propertyIds Property IDs in the slots */
	public function setPropertyIds(?array $propertyIds) {
		$this->propertyIds = $propertyIds;
	}
    /**
     * @param array|null $propertyIds Property IDs in the slots
     * @return SetLevelSyncRequest
     */
	public function withPropertyIds(?array $propertyIds): SetLevelSyncRequest {
		$this->propertyIds = $propertyIds;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): SetLevelSyncRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?SetLevelSyncRequest {
        if ($data === null) {
            return null;
        }
        return (new SetLevelSyncRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withAccessToken(array_key_exists('accessToken', $data) && $data['accessToken'] !== null ? $data['accessToken'] : null)
            ->withExperienceName(array_key_exists('experienceName', $data) && $data['experienceName'] !== null ? $data['experienceName'] : null)
            ->withPropertyIds(!array_key_exists('propertyIds', $data) || $data['propertyIds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['propertyIds']
            ));
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "accessToken" => $this->getAccessToken(),
            "experienceName" => $this->getExperienceName(),
            "propertyIds" => $this->getPropertyIds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getPropertyIds()
            ),
        );
    }
}