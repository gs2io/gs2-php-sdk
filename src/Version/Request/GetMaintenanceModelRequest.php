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

namespace Gs2\Version\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for getMaintenanceModel: Get Maintenance Model
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#getmaintenancemodel
 */
class GetMaintenanceModelRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Maintenance Model name */
    private $maintenanceName;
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
     * @return GetMaintenanceModelRequest
     */
	public function withNamespaceName(?string $namespaceName): GetMaintenanceModelRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Maintenance Model name */
	public function getMaintenanceName(): ?string {
		return $this->maintenanceName;
	}
    /** @param string|null $maintenanceName Maintenance Model name */
	public function setMaintenanceName(?string $maintenanceName) {
		$this->maintenanceName = $maintenanceName;
	}
    /**
     * @param string|null $maintenanceName Maintenance Model name
     * @return GetMaintenanceModelRequest
     */
	public function withMaintenanceName(?string $maintenanceName): GetMaintenanceModelRequest {
		$this->maintenanceName = $maintenanceName;
		return $this;
	}

    public static function fromJson(?array $data): ?GetMaintenanceModelRequest {
        if ($data === null) {
            return null;
        }
        return (new GetMaintenanceModelRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withMaintenanceName(array_key_exists('maintenanceName', $data) && $data['maintenanceName'] !== null ? $data['maintenanceName'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "maintenanceName" => $this->getMaintenanceName(),
        );
    }
}