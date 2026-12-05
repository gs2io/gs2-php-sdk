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

namespace Gs2\Log\Model;

use Gs2\Core\Model\IModel;


/**
 * Resource Flow Trigger
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#resourceflowtrigger
 */
class ResourceFlowTrigger implements IModel {
	/**
     * @var string Key of what progressed (`<service>.<model>[<key values joined by :>]`, such as `mission.complete[namespace:missionGroup]`)
	 */
	private $key;
	/**
     * @var float Number of times it progressed with the pivot (split equally when one request moved several resources)
	 */
	private $count;
    /** @return string|null Key of what progressed (`<service>.<model>[<key values joined by :>]`, such as `mission.complete[namespace:missionGroup]`) */
	public function getKey(): ?string {
		return $this->key;
	}
    /** @param string|null $key Key of what progressed (`<service>.<model>[<key values joined by :>]`, such as `mission.complete[namespace:missionGroup]`) */
	public function setKey(?string $key) {
		$this->key = $key;
	}
    /**
     * @param string|null $key Key of what progressed (`<service>.<model>[<key values joined by :>]`, such as `mission.complete[namespace:missionGroup]`)
     * @return ResourceFlowTrigger
     */
	public function withKey(?string $key): ResourceFlowTrigger {
		$this->key = $key;
		return $this;
	}
    /** @return float|null Number of times it progressed with the pivot (split equally when one request moved several resources) */
	public function getCount(): ?float {
		return $this->count;
	}
    /** @param float|null $count Number of times it progressed with the pivot (split equally when one request moved several resources) */
	public function setCount(?float $count) {
		$this->count = $count;
	}
    /**
     * @param float|null $count Number of times it progressed with the pivot (split equally when one request moved several resources)
     * @return ResourceFlowTrigger
     */
	public function withCount(?float $count): ResourceFlowTrigger {
		$this->count = $count;
		return $this;
	}

    public static function fromJson(?array $data): ?ResourceFlowTrigger {
        if ($data === null) {
            return null;
        }
        return (new ResourceFlowTrigger())
            ->withKey(array_key_exists('key', $data) && $data['key'] !== null ? $data['key'] : null)
            ->withCount(array_key_exists('count', $data) && $data['count'] !== null ? $data['count'] : null);
    }

    public function toJson(): array {
        return array(
            "key" => $this->getKey(),
            "count" => $this->getCount(),
        );
    }
}