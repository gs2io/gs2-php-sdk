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

namespace Gs2\Version\Model;

use Gs2\Core\Model\IModel;


/**
 * Running Maintenance
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#maintenance
 */
class Maintenance implements IModel {
	/**
     * @var string Maintenance Model name
	 */
	private $name;
	/**
     * @var string Metadata of the Maintenance Model
	 */
	private $metadata;
	/**
     * @var bool Whether the maintenance stops all APIs
	 */
	private $stopsAllApis;
	/**
     * @var int End of the maintenance
	 */
	private $endAt;
    /** @return string|null Maintenance Model name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Maintenance Model name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Maintenance Model name
     * @return Maintenance
     */
	public function withName(?string $name): Maintenance {
		$this->name = $name;
		return $this;
	}
    /** @return string|null Metadata of the Maintenance Model */
	public function getMetadata(): ?string {
		return $this->metadata;
	}
    /** @param string|null $metadata Metadata of the Maintenance Model */
	public function setMetadata(?string $metadata) {
		$this->metadata = $metadata;
	}
    /**
     * @param string|null $metadata Metadata of the Maintenance Model
     * @return Maintenance
     */
	public function withMetadata(?string $metadata): Maintenance {
		$this->metadata = $metadata;
		return $this;
	}
    /** @return bool|null Whether the maintenance stops all APIs */
	public function getStopsAllApis(): ?bool {
		return $this->stopsAllApis;
	}
    /** @param bool|null $stopsAllApis Whether the maintenance stops all APIs */
	public function setStopsAllApis(?bool $stopsAllApis) {
		$this->stopsAllApis = $stopsAllApis;
	}
    /**
     * @param bool|null $stopsAllApis Whether the maintenance stops all APIs
     * @return Maintenance
     */
	public function withStopsAllApis(?bool $stopsAllApis): Maintenance {
		$this->stopsAllApis = $stopsAllApis;
		return $this;
	}
    /** @return int|null End of the maintenance */
	public function getEndAt(): ?int {
		return $this->endAt;
	}
    /** @param int|null $endAt End of the maintenance */
	public function setEndAt(?int $endAt) {
		$this->endAt = $endAt;
	}
    /**
     * @param int|null $endAt End of the maintenance
     * @return Maintenance
     */
	public function withEndAt(?int $endAt): Maintenance {
		$this->endAt = $endAt;
		return $this;
	}

    public static function fromJson(?array $data): ?Maintenance {
        if ($data === null) {
            return null;
        }
        return (new Maintenance())
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withMetadata(array_key_exists('metadata', $data) && $data['metadata'] !== null ? $data['metadata'] : null)
            ->withStopsAllApis(array_key_exists('stopsAllApis', $data) ? $data['stopsAllApis'] : null)
            ->withEndAt(array_key_exists('endAt', $data) && $data['endAt'] !== null ? $data['endAt'] : null);
    }

    public function toJson(): array {
        return array(
            "name" => $this->getName(),
            "metadata" => $this->getMetadata(),
            "stopsAllApis" => $this->getStopsAllApis(),
            "endAt" => $this->getEndAt(),
        );
    }
}