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
 * Resource Flow Node
 *
 * @see https://docs.gs2.io/api_reference/log/sdk/#resourceflownode
 */
class ResourceFlowNode implements IModel {
	/**
     * @var int Column of the node (0 is the leftmost)
	 */
	private $column;
	/**
     * @var string Kind of the node:
	 */
	private $kind;
	/**
     * @var string Key of the resource or process (the process for `context`; empty for `other`, `nothing` and `balance`)
	 */
	private $key;
    /** @return int|null Column of the node (0 is the leftmost) */
	public function getColumn(): ?int {
		return $this->column;
	}
    /** @param int|null $column Column of the node (0 is the leftmost) */
	public function setColumn(?int $column) {
		$this->column = $column;
	}
    /**
     * @param int|null $column Column of the node (0 is the leftmost)
     * @return ResourceFlowNode
     */
	public function withColumn(?int $column): ResourceFlowNode {
		$this->column = $column;
		return $this;
	}
    /** @return string|null Kind of the node: */
	public function getKind(): ?string {
		return $this->kind;
	}
    /** @param string|null $kind Kind of the node: */
	public function setKind(?string $kind) {
		$this->kind = $kind;
	}
    /**
     * @param string|null $kind Kind of the node:
     * @return ResourceFlowNode
     */
	public function withKind(?string $kind): ResourceFlowNode {
		$this->kind = $kind;
		return $this;
	}
    /** @return string|null Key of the resource or process (the process for `context`; empty for `other`, `nothing` and `balance`) */
	public function getKey(): ?string {
		return $this->key;
	}
    /** @param string|null $key Key of the resource or process (the process for `context`; empty for `other`, `nothing` and `balance`) */
	public function setKey(?string $key) {
		$this->key = $key;
	}
    /**
     * @param string|null $key Key of the resource or process (the process for `context`; empty for `other`, `nothing` and `balance`)
     * @return ResourceFlowNode
     */
	public function withKey(?string $key): ResourceFlowNode {
		$this->key = $key;
		return $this;
	}

    public static function fromJson(?array $data): ?ResourceFlowNode {
        if ($data === null) {
            return null;
        }
        return (new ResourceFlowNode())
            ->withColumn(array_key_exists('column', $data) && $data['column'] !== null ? $data['column'] : null)
            ->withKind(array_key_exists('kind', $data) && $data['kind'] !== null ? $data['kind'] : null)
            ->withKey(array_key_exists('key', $data) && $data['key'] !== null ? $data['key'] : null);
    }

    public function toJson(): array {
        return array(
            "column" => $this->getColumn(),
            "kind" => $this->getKind(),
            "key" => $this->getKey(),
        );
    }
}