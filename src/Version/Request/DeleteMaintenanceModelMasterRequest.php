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
 * Request for deleteMaintenanceModelMaster: Delete Maintenance Model Master
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#deletemaintenancemodelmaster
 */
class DeleteMaintenanceModelMasterRequest extends Gs2BasicRequest {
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
     * @return DeleteMaintenanceModelMasterRequest
     */
	public function withNamespaceName(?string $namespaceName): DeleteMaintenanceModelMasterRequest {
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
     * @return DeleteMaintenanceModelMasterRequest
     */
	public function withMaintenanceName(?string $maintenanceName): DeleteMaintenanceModelMasterRequest {
		$this->maintenanceName = $maintenanceName;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteMaintenanceModelMasterRequest {
        if ($data === null) {
            return null;
        }
        return (new DeleteMaintenanceModelMasterRequest())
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